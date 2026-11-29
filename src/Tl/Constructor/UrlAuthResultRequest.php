<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Details about the authorization request, for more info click here »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/urlAuthResultRequest.html
 *
 * @param Type\User $bot Username of a bot, which will be used for user authorization. If not
 *     specified, the current bot's username will be assumed. The url's domain
 *     must be the same as the domain linked with the bot. See [Linking your
 *     domain to the
 *     bot](https://core.telegram.org/widgets/login#linking-your-domain-to-the-bot)
 *     for more details.
 * @param string $domain The domain name of the website on which the user will log in.
 * @param bool $request_write_access Whether the bot would like to send messages to the user
 * @param bool $request_phone_number
 * @param bool $match_codes_first
 * @param bool $is_app
 * @param bool $request_wallet
 * @param string|null $browser
 * @param string|null $platform
 * @param string|null $ip
 * @param string|null $region
 * @param list<string>|null $match_codes
 * @param int|null $user_id_hint
 * @param string|null $verified_app_name
 * @param int|null $tc_session_id
 * @param string|null $tc_client_id
 */
final readonly class UrlAuthResultRequest implements \Bazzastyle\BazzaUserBot\Tl\Type\UrlAuthResult
{
    use ConstructorTrait;

    public const TL = 'urlAuthResultRequest';
    public const FLAG_TRUE = ['request_write_access', 'request_phone_number', 'match_codes_first', 'is_app', 'request_wallet'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\User $bot,
        public string $domain,
        public bool $request_write_access = false,
        public bool $request_phone_number = false,
        public bool $match_codes_first = false,
        public bool $is_app = false,
        public bool $request_wallet = false,
        public ?string $browser = null,
        public ?string $platform = null,
        public ?string $ip = null,
        public ?string $region = null,
        public ?array $match_codes = null,
        public ?int $user_id_hint = null,
        public ?string $verified_app_name = null,
        public ?int $tc_session_id = null,
        public ?string $tc_client_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot: Hydrator::object($data['bot'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            domain: (string) ($data['domain'] ?? ''),
            request_write_access: (bool) ($data['request_write_access'] ?? false),
            request_phone_number: (bool) ($data['request_phone_number'] ?? false),
            match_codes_first: (bool) ($data['match_codes_first'] ?? false),
            is_app: (bool) ($data['is_app'] ?? false),
            request_wallet: (bool) ($data['request_wallet'] ?? false),
            browser: isset($data['browser']) ? (string) $data['browser'] : null,
            platform: isset($data['platform']) ? (string) $data['platform'] : null,
            ip: isset($data['ip']) ? (string) $data['ip'] : null,
            region: isset($data['region']) ? (string) $data['region'] : null,
            match_codes: isset($data['match_codes']) ? Hydrator::deep($data['match_codes']) : null,
            user_id_hint: isset($data['user_id_hint']) ? (int) $data['user_id_hint'] : null,
            verified_app_name: isset($data['verified_app_name']) ? (string) $data['verified_app_name'] : null,
            tc_session_id: isset($data['tc_session_id']) ? (int) $data['tc_session_id'] : null,
            tc_client_id: isset($data['tc_client_id']) ? (string) $data['tc_client_id'] : null,
        );
    }
}
