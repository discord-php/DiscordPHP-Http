<?php

/*
 * This file is a part of the DiscordPHP-Http project.
 *
 * Copyright (c) 2021-present David Cole <david.cole1340@gmail.com>
 *
 * This file is subject to the MIT license that is bundled
 * with this source code in the LICENSE file.
 */

namespace Discord\Http;

class Endpoint implements EndpointInterface
{
    use EndpointTrait;
 
    /** GET */
    public const GATEWAY = 'gateway';
    /** GET */
    public const GATEWAY_BOT = self::GATEWAY.'/bot';

    /** GET */
    public const APPLICATION_SKUS = 'applications/:application_id/skus';
    /** GET, POST */
    public const APPLICATION_EMOJIS = 'applications/:application_id/emojis';
    /** GET, PATCH, DELETE */
    public const APPLICATION_EMOJI = 'applications/:application_id/emojis/:emoji_id';
    /** GET, POST */
    public const APPLICATION_ENTITLEMENTS = 'applications/:application_id/entitlements';
    /** GET, DELETE */
    public const APPLICATION_ENTITLEMENT = self::APPLICATION_ENTITLEMENTS.'/:entitlement_id';
    /** POST */
    public const APPLICATION_ENTITLEMENT_CONSUME = self::APPLICATION_ENTITLEMENT.'/consume';
    /** GET, POST, PUT */
    public const GLOBAL_APPLICATION_COMMANDS = 'applications/:application_id/commands';
    /** GET, PATCH, DELETE */
    public const GLOBAL_APPLICATION_COMMAND = self::GLOBAL_APPLICATION_COMMANDS.'/:command_id';
    /** GET, POST, PUT */
    public const GUILD_APPLICATION_COMMANDS = 'applications/:application_id/guilds/:guild_id/commands';
    /** GET, PUT */
    public const GUILD_APPLICATION_COMMANDS_PERMISSIONS = self::GUILD_APPLICATION_COMMANDS.'/permissions';
    /** GET, PATCH, DELETE */
    public const GUILD_APPLICATION_COMMAND = self::GUILD_APPLICATION_COMMANDS.'/:command_id';
    /** GET, PUT */
    public const GUILD_APPLICATION_COMMAND_PERMISSIONS = self::GUILD_APPLICATION_COMMANDS.'/:command_id/permissions';
    /** POST */
    public const INTERACTION_RESPONSE = 'interactions/:interaction_id/:interaction_token/callback';
    /** POST */
    public const CREATE_INTERACTION_FOLLOW_UP = 'webhooks/:application_id/:interaction_token';
    /** GET, PATCH, DELETE */
    public const ORIGINAL_INTERACTION_RESPONSE = self::CREATE_INTERACTION_FOLLOW_UP.'/messages/@original';
    /** GET, PATCH, DELETE */
    public const INTERACTION_FOLLOW_UP = self::CREATE_INTERACTION_FOLLOW_UP.'/messages/:message_id';
    /** GET */
    public const SKU_SUBSCRIPTIONS = '/skus/:sku_id/subscriptions';
    /** GET */
    public const SKU_SUBSCRIPTION = self::SKU_SUBSCRIPTIONS.'/:subscription_id';

    /** GET */
    public const AUDIT_LOG = 'guilds/:guild_id/audit-logs';

    /** GET, PATCH, DELETE */
    public const CHANNEL = 'channels/:channel_id';
    /** GET, POST */
    public const CHANNEL_MESSAGES = self::CHANNEL.'/messages';
    /** GET, PATCH, DELETE */
    public const CHANNEL_MESSAGE = self::CHANNEL.'/messages/:message_id';
    /** POST */
    public const CHANNEL_CROSSPOST_MESSAGE = self::CHANNEL.'/messages/:message_id/crosspost';
    /** POST */
    public const CHANNEL_MESSAGES_BULK_DELETE = self::CHANNEL.'/messages/bulk-delete';
    /** PUT, DELETE */
    public const CHANNEL_PERMISSIONS = self::CHANNEL.'/permissions/:overwrite_id';
    /** GET - Proposed in discord/discord-api-docs#8695. */
    public const CHANNEL_MEMBER_PERMISSIONS = self::CHANNEL.'/permissions/member/:user_id';
    /** GET - Proposed in discord/discord-api-docs#8695. */
    public const CHANNEL_ROLE_PERMISSIONS = self::CHANNEL.'/permissions/role/:role_id';
    /** GET, POST */
    public const CHANNEL_INVITES = self::CHANNEL.'/invites';
    /** POST */
    public const CHANNEL_FOLLOW = self::CHANNEL.'/followers';
    /** POST */
    public const CHANNEL_TYPING = self::CHANNEL.'/typing';
    /** @deprecated Use `CHANNEL_MESSAGES_PINS` */
    public const CHANNEL_PINS = self::CHANNEL.'/pins';
    /** @deprecated Use `CHANNEL_MESSAGES_PIN` */
    public const CHANNEL_PIN = self::CHANNEL.'/pins/:message_id';
    /** GET */
    public const CHANNEL_MESSAGES_PINS = self::CHANNEL.'/messages/pins';
    /** PUT, DELETE */
    public const CHANNEL_MESSAGES_PIN = self::CHANNEL.'/messages/pins/:message_id';
    /** POST */
    public const CHANNEL_THREADS = self::CHANNEL.'/threads';
    /** GET */
    public const CHANNEL_THREADS_SEARCH = self::CHANNEL_THREADS.'/search';
    /** POST */
    public const CHANNEL_MESSAGE_THREADS = self::CHANNEL_MESSAGE.'/threads';
    /** GET */
    public const CHANNEL_THREADS_ARCHIVED_PUBLIC = self::CHANNEL_THREADS.'/archived/public';
    /** GET */
    public const CHANNEL_THREADS_ARCHIVED_PRIVATE = self::CHANNEL_THREADS.'/archived/private';
    /** GET */
    public const CHANNEL_THREADS_ARCHIVED_PRIVATE_ME = self::CHANNEL.'/users/@me/threads/archived/private';
    /** POST */
    public const CHANNEL_SEND_SOUNDBOARD_SOUND = self::CHANNEL.'/send-soundboard-sound';
    /** PUT */
    public const CHANNEL_VOICE_STATUS = self::CHANNEL.'/voice-status';
    /** PUT, DELETE */
    public const CHANNEL_RECIPIENT = self::CHANNEL.'/recipients/:user_id';

    /** GET, PATCH, DELETE */
    public const THREAD = 'channels/:thread_id';
    /** GET */
    public const THREAD_MEMBERS = self::THREAD.'/thread-members';
    /** GET, PUT, DELETE */
    public const THREAD_MEMBER = self::THREAD_MEMBERS.'/:user_id';
    /** PUT, DELETE */
    public const THREAD_MEMBER_ME = self::THREAD_MEMBERS.'/@me';

    /** GET, DELETE */
    public const MESSAGE_REACTION_ALL = self::CHANNEL.'/messages/:message_id/reactions';
    /** GET, DELETE */
    public const MESSAGE_REACTION_EMOJI = self::CHANNEL.'/messages/:message_id/reactions/:emoji';
    /** PUT, DELETE */
    public const OWN_MESSAGE_REACTION = self::CHANNEL.'/messages/:message_id/reactions/:emoji/@me';
    /** DELETE */
    public const USER_MESSAGE_REACTION = self::CHANNEL.'/messages/:message_id/reactions/:emoji/:user_id';

    /** GET */
    protected const MESSAGE_POLL = self::CHANNEL.'/polls/:message_id';
    /** GET */
    public const MESSAGE_POLL_ANSWER = self::MESSAGE_POLL.'/answers/:answer_id';
    /** POST */
    public const MESSAGE_POLL_EXPIRE = self::MESSAGE_POLL.'/expire';

    /** GET, POST */
    public const CHANNEL_WEBHOOKS = self::CHANNEL.'/webhooks';

    /** POST */
    public const GUILDS = 'guilds';
    /** GET, PATCH, DELETE */
    public const GUILD = 'guilds/:guild_id';
    /** GET */
    public const GUILD_NEW_MEMBER_WELCOME = self::GUILD.'/new-member-welcome';
    /** GET, POST, PATCH */
    public const GUILD_CHANNELS = self::GUILD.'/channels';
    /** GET */
    public const GUILD_THREADS_ACTIVE = self::GUILD.'/threads/active';
    /** GET */
    public const GUILD_MESSAGES_SEARCH = self::GUILD.'/messages/search';

    /** GET */
    public const GUILD_MEMBERS = self::GUILD.'/members';
    /** GET */
    public const GUILD_MEMBERS_SEARCH = self::GUILD.'/members/search';
    /** GET, PATCH, PUT, DELETE */
    public const GUILD_MEMBER = self::GUILD.'/members/:user_id';
    /** GET - Proposed in discord/discord-api-docs#8695. */
    public const GUILD_MEMBER_PERMISSIONS = self::GUILD.'/permissions/member/:user_id';
    /** GET - Proposed in discord/discord-api-docs#8695. */
    public const GUILD_ROLE_PERMISSIONS = self::GUILD.'/permissions/role/:role_id';
    /** PATCH */
    public const GUILD_MEMBER_SELF = self::GUILD.'/members/@me';
    /** @deprecated 9.0.9 Use `GUILD_MEMBER_SELF` */
    public const GUILD_MEMBER_SELF_NICK = self::GUILD.'/members/@me/nick';
    /** PUT, DELETE */
    public const GUILD_MEMBER_ROLE = self::GUILD.'/members/:user_id/roles/:role_id';

    /** GET */
    public const GUILD_BANS = self::GUILD.'/bans';
    /** GET, PUT, DELETE */
    public const GUILD_BAN = self::GUILD.'/bans/:user_id';
    /** POST */
    public const GUILD_BAN_BULK = self::GUILD.'/bulk-ban';

    /** GET, POST, PATCH */
    public const GUILD_ROLES = self::GUILD.'/roles';
    /** GET */
    public const GUILD_ROLES_MEMBER_COUNTS = self::GUILD.'/roles/member-counts';
    /** GET, POST, PATCH, DELETE */
    public const GUILD_ROLE = self::GUILD.'/roles/:role_id';

    /** POST */
    public const GUILD_MFA = self::GUILD.'/mfa';

    /** GET, POST */
    public const GUILD_INVITES = self::GUILD.'/invites';

    /** GET, POST */
    public const GUILD_INTEGRATIONS = self::GUILD.'/integrations';
    /** PATCH, DELETE */
    public const GUILD_INTEGRATION = self::GUILD.'/integrations/:integration_id';
    /** POST */
    public const GUILD_INTEGRATION_SYNC = self::GUILD.'/integrations/:integration_id/sync';

    /** GET, POST */
    public const GUILD_EMOJIS = self::GUILD.'/emojis';
    /** GET, PATCH, DELETE */
    public const GUILD_EMOJI = self::GUILD.'/emojis/:emoji_id';

    /** GET */
    public const GUILD_PREVIEW = self::GUILD.'/preview';
    /** GET, POST */
    public const GUILD_PRUNE = self::GUILD.'/prune';
    /** GET */
    public const GUILD_REGIONS = self::GUILD.'/regions';
    /** GET, PATCH */
    public const GUILD_WIDGET_SETTINGS = self::GUILD.'/widget';
    /** GET */
    public const GUILD_WIDGET = self::GUILD.'/widget.json';
    /** GET */
    public const GUILD_WIDGET_IMAGE = self::GUILD.'/widget.png';
    /** GET, PATCH */
    public const GUILD_WELCOME_SCREEN = self::GUILD.'/welcome-screen';
    /** GET, PUT */
    public const GUILD_ONBOARDING = self::GUILD.'/onboarding';
    /** PUT */
    public const GUILD_INCIDENT_ACTIONS = self::GUILD.'/incident-actions';
    /** GET */
    public const LIST_VOICE_REGIONS = 'voice/regions';
    /** GET, PATCH */
    public const GUILD_USER_CURRENT_VOICE_STATE = self::GUILD.'/voice-states/@me';
    /** GET, PATCH */
    public const GUILD_USER_VOICE_STATE = self::GUILD.'/voice-states/:user_id';
    /** GET */
    public const GUILD_VANITY_URL = self::GUILD.'/vanity-url';
    /** GET, PATCH */
    public const GUILD_MEMBERSHIP_SCREENING = self::GUILD.'/member-verification';
    /** GET */
    public const GUILD_JOIN_REQUESTS = self::GUILD.'/requests';
    /** PATCH */
    public const GUILD_JOIN_REQUEST = self::GUILD_JOIN_REQUESTS.'/:join_request_id';
    /** GET */
    public const GUILD_WEBHOOKS = self::GUILD.'/webhooks';

    /** GET, POST */
    public const GUILD_STICKERS = self::GUILD.'/stickers';
    /** GET, PATCH, DELETE */
    public const GUILD_STICKER = self::GUILD.'/stickers/:sticker_id';

    /** GET */
    public const STICKER = 'stickers/:sticker_id';
    /** GET */
    public const STICKER_PACKS = 'sticker-packs';
    /** GET */
    public const STICKER_PACK = self::STICKER_PACKS.'/:pack_id';

    /** GET, POST */
    public const GUILD_SCHEDULED_EVENTS = self::GUILD.'/scheduled-events';
    /** GET, PATCH, DELETE */
    public const GUILD_SCHEDULED_EVENT = self::GUILD_SCHEDULED_EVENTS.'/:guild_scheduled_event_id';
    /** GET */
    public const GUILD_SCHEDULED_EVENT_USERS = self::GUILD_SCHEDULED_EVENT.'/users';
    /** GET */
    public const GUILD_SCHEDULED_EVENT_USERS_COUNT = self::GUILD_SCHEDULED_EVENT_USERS.'/counts';
    /** GET, POST */
    public const GUILD_SCHEDULED_EVENT_EXCEPTIONS = self::GUILD_SCHEDULED_EVENT.'/exceptions';
    /** PATCH, DELETE */
    public const GUILD_SCHEDULED_EVENT_EXCEPTION = self::GUILD_SCHEDULED_EVENT_EXCEPTIONS.'/:event_exception_id';
    /** GET */
    public const GUILD_SCHEDULED_EVENT_EXCEPTION_USERS = self::GUILD_SCHEDULED_EVENT.'/:event_exception_id/users';

    /** GET, POST */
    public const GUILD_SOUNDBOARD_SOUNDS = self::GUILD.'/soundboard-sounds';
    /** GET, PATCH, DELETE */
    public const GUILD_SOUNDBOARD_SOUND = self::GUILD.'/soundboard-sounds/:sound_id';

    /** GET, DELETE */
    public const INVITE = 'invites/:code';
    /** GET, PUT */
    public const INVITE_TARGET_USERS = self::INVITE.'/target-users';
    /** PUT */
    public const INVITE_TARGET_USERS_ADD = self::INVITE_TARGET_USERS.'/:user_id';
    /** DELETE */
    public const INVITE_TARGET_USERS_REMOVE = self::INVITE_TARGET_USERS.'/:user_id';
    /** POST */
    public const INVITE_TARGET_USERS_BULK_ADD = self::INVITE_TARGET_USERS.'/bulk-add';
    /** POST */
    public const INVITE_TARGET_USERS_BULK_DELETE = self::INVITE_TARGET_USERS.'/bulk-delete';
    /** GET */
    public const INVITE_TARGET_USERS_JOB_STATUS = self::INVITE_TARGET_USERS.'/job-status';

    /** POST */
    public const STAGE_INSTANCES = 'stage-instances';
    /** GET, PATCH, DELETE */
    public const STAGE_INSTANCE = 'stage-instances/:channel_id';

    /** GET, POST */
    public const GUILDS_TEMPLATE = self::GUILDS.'/templates/:template_code';
    /** GET, POST */
    public const GUILD_TEMPLATES = self::GUILD.'/templates';
    /** PUT, PATCH, DELETE */
    public const GUILD_TEMPLATE = self::GUILD.'/templates/:template_code';

    /** GET, POST */
    public const GUILD_AUTO_MODERATION_RULES = self::GUILD.'/auto-moderation/rules';
    /** GET, PATCH, DELETE */
    public const GUILD_AUTO_MODERATION_RULE = self::GUILD.'/auto-moderation/rules/:auto_moderation_rule_id';

    /** POST, PUT */
    public const LOBBIES = 'lobbies';
    /** GET, PATCH, DELETE */
    public const LOBBY = self::LOBBIES.'/:lobby_id';
    /** PUT, DELETE */
    public const LOBBY_MEMBER = self::LOBBY.'/members/:user_id';
    /** DELETE */
    public const LOBBY_SELF = self::LOBBY.'/members/@me';
    /** PATCH */
    public const LOBBY_CHANNEL_LINKING = self::LOBBY.'/channel-linking';

    /** GET */
    public const SOUNDBOARD_DEFAULT_SOUNDS = 'soundboard-default-sounds';

    /** GET, PATCH */
    public const USER_CURRENT = 'users/@me';
    /** GET */
    public const USER = 'users/:user_id';
    /** GET */
    public const USER_CURRENT_GUILDS = self::USER_CURRENT.'/guilds';
    /** DELETE */
    public const USER_CURRENT_GUILD = self::USER_CURRENT.'/guilds/:guild_id';
    /** GET */
    public const USER_CURRENT_MEMBER = self::USER_CURRENT_GUILD.'/member';
    /** GET, POST */
    public const USER_CURRENT_CHANNELS = self::USER_CURRENT.'/channels';
    /** GET */
    public const USER_CURRENT_CONNECTIONS = self::USER_CURRENT.'/connections';
    /** GET, PUT, DELETE */
    public const USER_CURRENT_APPLICATION_ROLE_CONNECTION = self::USER_CURRENT.'/applications/:application_id/role-connection';
    /** GET */
    public const USER_CURRENT_APPLICATION_ENTITLEMENTS = self::USER_CURRENT.'/applications/:application_id/entitlements';
    /** GET, PATCH */
    public const APPLICATION = 'applications/:application_id';
    /** GET, PATCH */
    public const APPLICATION_CURRENT = 'applications/@me';
    /** GET */
    public const APPLICATION_ACTIVITY_INSTANCE = 'applications/:application_id/activity-instances/:instance_id';

    /** GET, PATCH, DELETE */
    public const WEBHOOK = 'webhooks/:webhook_id';
    /** GET, PATCH, DELETE */
    public const WEBHOOK_TOKEN = 'webhooks/:webhook_id/:webhook_token';
    /** POST */
    public const WEBHOOK_EXECUTE = self::WEBHOOK_TOKEN;
    /** POST */
    public const WEBHOOK_EXECUTE_SLACK = self::WEBHOOK_EXECUTE.'/slack';
    /** POST */
    public const WEBHOOK_EXECUTE_GITHUB = self::WEBHOOK_EXECUTE.'/github';
    /** GET, PATCH, DELETE */
    public const WEBHOOK_MESSAGE = self::WEBHOOK_TOKEN.'/messages/:message_id';

    /** GET, PUT */
    public const APPLICATION_ROLE_CONNECTION_METADATA = 'applications/:application_id/role-connections/metadata';
    /** GET, PATCH */
    public const APPLICATION_USER_IDENTITY_PROFILE = self::APPLICATION.'/users/:user_id/identities/:provider_issued_user_id/profile';
    /** GET */
    public const APPLICATION_IDENTITIES_BY_EXTERNAL_ID = self::APPLICATION.'/application-identities/:provider_type/:provider_issued_user_id';
    /** GET */
    public const USER_APPLICATION_IDENTITIES = self::USER.'/application-identities/:application_id';
    /** POST */
    public const USER_APPLICATION_IDENTITY_DELETE = self::USER_APPLICATION_IDENTITIES.'/:provider_type/:provider_issued_user_id/delete';

    /**
     * Bearer.
     */

    /** POST */
    public const APPLICATION_ATTACHMENT = 'applications/:application_id/attachment';
    /** GET */
    public const OAUTH2_ME = 'oauth2/@me';
    /** GET */
    public const OAUTH2_APPLICATIONS_ME = 'oauth2/applications/@me';
    /** GET */
    public const OAUTH2_KEYS = 'oauth2/keys';
    /** GET */
    public const OAUTH2_USERINFO = 'oauth2/userinfo';
    /** POST */
    public const OAUTH2_TOKEN = 'oauth2/token';
    /** POST */
    public const OAUTH2_TOKEN_REVOKE = self::OAUTH2_TOKEN.'/revoke';
    /** POST */
    public const OAUTH2_DEVICE_AUTHORIZE = 'oauth2/device/authorize';

    /**
     * Social SDK Layer.
     */

    /** POST */
    public const LOBBY_MEMBER_ME_INVITES = self::LOBBY.'/members/@me/invites';
    /** POST */
    public const LOBBY_MEMBERS_BULK = self::LOBBY.'/members/bulk';
    /** POST */
    public const LOBBY_MEMBER_INVITES = self::LOBBY.'/members/:user_id/invites';
    /** GET, POST */
    public const LOBBY_MESSAGES = self::LOBBY.'/messages';
    /** PUT */
    public const LOBBY_MESSAGE_MODERATION_METADATA = self::LOBBY.'/messages/:message_id/moderation-metadata';

    /** PUT */
    public const PARTNER_SDK_DMS_MESSAGE_MODERATION_METADATA = 'partner-sdk/dms/:user_id_1/:user_id_2/messages/:message_id/moderation-metadata';
    /** POST */
    public const PARTNER_SDK_PROVISIONAL_ACCOUNTS_UNMERGE = 'partner-sdk/provisional-accounts/unmerge';
    /** POST */
    public const PARTNER_SDK_PROVISIONAL_ACCOUNTS_UNMERGE_BOT = self::PARTNER_SDK_PROVISIONAL_ACCOUNTS_UNMERGE.'/bot';
    /** POST */
    public const PARTNER_SDK_TOKEN = 'partner-sdk/token';
    /** POST */
    public const PARTNER_SDK_TOKEN_BOT = self::PARTNER_SDK_TOKEN.'/bot';
    /** POST */
    public const PARTNER_SDK_CHILD_TOKEN = 'partner-sdk/child-token';

    /**
     * Regex to identify parameters in endpoints.
     *
     * @var string
     */
    public const REGEX = '/:([^\/]*)/';

    /**
     * A list of parameters considered 'major' by Discord.
     *
     * @see https://discord.com/developers/docs/topics/rate-limits
     * @var string[]
     */
    public const MAJOR_PARAMETERS = ['channel_id', 'guild_id', 'webhook_id', 'thread_id'];

    /**
     * The string version of the endpoint, including all parameters.
     *
     * @var string
     */
    protected $endpoint;

    /**
     * Array of placeholders to be replaced in the endpoint.
     *
     * @var string[]
     */
    protected $vars = [];

    /**
     * Array of arguments to substitute into the endpoint.
     *
     * @var string[]
     */
    protected $args = [];

    /**
     * Array of query data to be appended
     * to the end of the endpoint with `http_build_query`.
     *
     * @var array
     */
    protected $query = [];

    /**
     * Creates an endpoint class.
     *
     * @param string $endpoint
     */
    public function __construct(string $endpoint)
    {
        $this->endpoint = $endpoint;

        if (preg_match_all(self::REGEX, $endpoint, $vars)) {
            $this->vars = $vars[1] ?? [];
        }
    }
}
