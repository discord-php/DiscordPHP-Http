<?php

/*
 * This file is a part of the DiscordPHP-Http project.
 *
 * Copyright (c) 2021-present David Cole <david.cole1340@gmail.com>
 *
 * This file is subject to the MIT license that is bundled
 * with this source code in the LICENSE file.
 */

namespace Tests\Discord\Http;

use Discord\Http\DriverInterface;
use Discord\Http\Endpoint;
use Discord\Http\Http;
use Discord\Http\Request;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\NullLogger;
use React\EventLoop\Loop;
use React\Http\Message\Response;
use React\Promise\Deferred;
use React\Promise\PromiseInterface;

use function React\Promise\resolve;

class BucketTest extends TestCase
{
    /** @var object The driver, which answers with `$answers` in turn, and then with plain successes. */
    private $driver;

    /** @var Http */
    private $http;

    protected function setUp(): void
    {
        $this->driver = new class implements DriverInterface {
            /** @var array<ResponseInterface|PromiseInterface> */
            public $answers = [];

            /** @var array<array{0: string, 1: float}> The content and time of each request. */
            public $sent = [];

            public function runRequest(Request $request): PromiseInterface
            {
                $this->sent[] = [json_decode($request->getContent()), microtime(true)];
                $answer = array_shift($this->answers) ?? new Response(200, [], '{}');

                return $answer instanceof PromiseInterface ? $answer : resolve($answer);
            }
        };
        $this->http = new Http('Bot abc', Loop::get(), new NullLogger(), $this->driver);
    }

    public function testABucketIsFreedOnceItsRateLimitHasReset()
    {
        $this->driver->answers = [$this->limited(4, 0.05), $this->limited(4, 0.05)];

        $this->send('a', '1');
        $this->send('b', '2');
        $this->assertCount(2, $this->buckets());

        $this->wait(0.15);
        $this->assertCount(0, $this->buckets());
    }

    public function testABucketWithoutARateLimitIsFreedAtOnce()
    {
        $this->driver->answers = [new Response(200, [], '{}'), new Response(404, [], '{}')];

        $this->send('a', '1');
        $this->send('b', '2');

        $this->assertCount(0, $this->buckets());
    }

    public function testABucketIsKeptWhileItsRequestIsInFlight()
    {
        $answer = new Deferred();
        $this->driver->answers = [$answer->promise()];

        $this->send('a');
        $this->send('b');
        $this->wait(0.05);
        $this->assertCount(1, $this->buckets());
        $this->assertSame(['a'], $this->sent());

        $answer->resolve(new Response(200, [], '{}'));
        $this->assertSame(['a', 'b'], $this->sent());
        $this->assertCount(0, $this->buckets());
    }

    public function testAUsedUpRateLimitIsNotForgotten()
    {
        $this->driver->answers = [$this->limited(0, 0.2)];

        $this->send('a');
        $this->wait(0.05);
        $this->assertCount(1, $this->buckets());

        $done = $this->send('b');
        $this->assertSame(['a'], $this->sent(), 'the limit is still active');

        $this->wait(0.3);
        $this->assertSame(['a', 'b'], $this->sent());
        $this->assertGreaterThan(0.15, $this->driver->sent[1][1] - $this->driver->sent[0][1]);
        $this->assertTrue($done->settled);
        $this->assertCount(0, $this->buckets());
    }

    public function testAUsedUpRateLimitWithoutAResetTimeIsNotForgotten()
    {
        $this->driver->answers = [new Response(200, ['X-Ratelimit-Limit' => '5', 'X-Ratelimit-Remaining' => '0'], '{}')];

        $this->send('a');

        $this->assertCount(1, $this->buckets());
    }

    /**
     * @dataProvider provideRateLimitScopes
     */
    public function testRequestsRefusedByARateLimitAreRetried(bool $global)
    {
        $this->driver->answers = [new Response(429, [], json_encode(['global' => $global, 'retry_after' => 0.1]))];

        $first = $this->send('a');
        $second = $this->send('b');
        $this->wait(0.03);
        $this->assertCount(1, $this->buckets());
        $this->assertSame(['a'], $this->sent());

        $this->wait(0.2);
        $sent = $this->sent();
        sort($sent);
        $this->assertSame(['a', 'a', 'b'], $sent);
        $this->assertTrue($first->settled);
        $this->assertTrue($second->settled);
        $this->assertCount(0, $this->buckets());
    }

    public function provideRateLimitScopes(): array
    {
        return ['bucket' => [false], 'global' => [true]];
    }

    public function testAGlobalRateLimitReleasesEveryBucket()
    {
        $this->driver->answers = [new Response(429, [], json_encode(['global' => true, 'retry_after' => 0.05]))];
        $requests = [];

        foreach (['1', '2', '3'] as $channel) {
            $requests[] = $this->send($channel, $channel);
        }
        $this->assertCount(3, $this->buckets());

        $this->wait(0.15);
        foreach ($requests as $request) {
            $this->assertTrue($request->settled);
        }
        $this->assertCount(0, $this->buckets());
    }

    public function testARequestSentFromAResponseIsNotLost()
    {
        $second = null;
        $this->http->post(Endpoint::bind(Endpoint::CHANNEL_MESSAGES, '1'), 'a')->then(function () use (&$second) {
            $second = $this->send('b');
        });

        $this->assertSame(['a', 'b'], $this->sent());
        $this->assertTrue($second->settled);
        $this->assertCount(0, $this->buckets());
    }

    private function send(string $content, string $channel = '1'): object
    {
        $state = (object) ['settled' => false];
        $settle = static function () use ($state) {
            $state->settled = true;
        };
        $this->http->post(Endpoint::bind(Endpoint::CHANNEL_MESSAGES, $channel), $content)->then($settle, $settle);

        return $state;
    }

    private function limited(int $remaining, float $resetAfter): Response
    {
        return new Response(200, [
            'X-Ratelimit-Limit' => '5',
            'X-Ratelimit-Remaining' => (string) $remaining,
            'X-Ratelimit-Reset-After' => (string) $resetAfter,
        ], '{}');
    }

    /**
     * @return string[]
     */
    private function sent(): array
    {
        return array_column($this->driver->sent, 0);
    }

    private function buckets(): array
    {
        $property = new \ReflectionProperty(Http::class, 'buckets');
        if (PHP_VERSION_ID < 80100) {
            $property->setAccessible(true);
        }

        return $property->getValue($this->http);
    }

    private function wait(float $seconds): void
    {
        Loop::addTimer($seconds, static function () {
            Loop::stop();
        });
        Loop::run();
    }
}
