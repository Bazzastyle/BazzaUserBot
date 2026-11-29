<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Page theme
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/webPageAttributeTheme.html
 *
 * @param list<Type\Document>|null $documents Theme files
 * @param Type\ThemeSettings|null $settings Theme settings
 */
final readonly class WebPageAttributeTheme implements \Bazzastyle\BazzaUserBot\Tl\Type\WebPageAttribute
{
    use ConstructorTrait;

    public const TL = 'webPageAttributeTheme';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?array $documents = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ThemeSettings $settings = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            documents: isset($data['documents']) ? Hydrator::list($data['documents'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
            settings: isset($data['settings']) ? Hydrator::object($data['settings'], \Bazzastyle\BazzaUserBot\Tl\Type\ThemeSettings::class) : null,
        );
    }
}
