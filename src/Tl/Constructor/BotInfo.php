<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about bots (available bot commands, etc)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botInfo.html
 *
 * @param bool $has_preview_medias If set, the bot has some [preview medias for the configured Main
 *     Mini App, see here
 *     »](https://core.telegram.org/api/bots/webapps#main-mini-app-previews)
 *     for more info on Main Mini App preview medias.
 * @param int|null $user_id ID of the bot
 * @param string|null $description Description of the bot
 * @param Type\Photo|null $description_photo Description photo
 * @param Type\Document|null $description_document Description animation in MPEG4 format
 * @param list<Type\BotCommand>|null $commands Bot commands that can be used in the chat
 * @param Type\BotMenuButton|null $menu_button Indicates the action to execute when pressing the
 *     in-UI menu button for bots
 * @param string|null $privacy_policy_url The HTTP link to the privacy policy of the bot. If not
 *     set, then the `/privacy` command must be used, if
 *     supported by the bot (i.e. if it's present in the
 *     `commands` vector). If it isn't supported, then
 *     <https://telegram.org/privacy-tpa> must be opened,
 *     instead.
 * @param Type\BotAppSettings|null $app_settings [Mini app
 *     »](https://core.telegram.org/api/bots/webapps)
 *     settings
 * @param Type\BotVerifierSettings|null $verifier_settings This bot can [verify
 *     peers](https://core.telegram.org/api/bots/verification):
 *     this field contains more info about the
 *     verification the bot can assign to peers.
 */
final readonly class BotInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\BotInfo
{
    use ConstructorTrait;

    public const TL = 'botInfo';
    public const FLAG_TRUE = ['has_preview_medias'];

    public function __construct(
        public bool $has_preview_medias = false,
        public ?int $user_id = null,
        public ?string $description = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $description_photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $description_document = null,
        public ?array $commands = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BotMenuButton $menu_button = null,
        public ?string $privacy_policy_url = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BotAppSettings $app_settings = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BotVerifierSettings $verifier_settings = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            has_preview_medias: (bool) ($data['has_preview_medias'] ?? false),
            user_id: isset($data['user_id']) ? (int) $data['user_id'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            description_photo: isset($data['description_photo']) ? Hydrator::object($data['description_photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            description_document: isset($data['description_document']) ? Hydrator::object($data['description_document'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
            commands: isset($data['commands']) ? Hydrator::list($data['commands'], \Bazzastyle\BazzaUserBot\Tl\Type\BotCommand::class) : null,
            menu_button: isset($data['menu_button']) ? Hydrator::object($data['menu_button'], \Bazzastyle\BazzaUserBot\Tl\Type\BotMenuButton::class) : null,
            privacy_policy_url: isset($data['privacy_policy_url']) ? (string) $data['privacy_policy_url'] : null,
            app_settings: isset($data['app_settings']) ? Hydrator::object($data['app_settings'], \Bazzastyle\BazzaUserBot\Tl\Type\BotAppSettings::class) : null,
            verifier_settings: isset($data['verifier_settings']) ? Hydrator::object($data['verifier_settings'], \Bazzastyle\BazzaUserBot\Tl\Type\BotVerifierSettings::class) : null,
        );
    }
}
