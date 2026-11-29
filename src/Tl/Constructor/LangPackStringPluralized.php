<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A language pack string which has different forms based on the number of some object it mentions.
 *     See https://www.unicode.org/cldr/charts/latest/supplemental/language_plural_rules.html for more
 *     info
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/langPackStringPluralized.html
 *
 * @param string $key Localization key
 * @param string $other_value Default value
 * @param string|null $zero_value Value for zero objects
 * @param string|null $one_value Value for one object
 * @param string|null $two_value Value for two objects
 * @param string|null $few_value Value for a few objects
 * @param string|null $many_value Value for many objects
 */
final readonly class LangPackStringPluralized implements \Bazzastyle\BazzaUserBot\Tl\Type\LangPackString
{
    use ConstructorTrait;

    public const TL = 'langPackStringPluralized';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $key,
        public string $other_value,
        public ?string $zero_value = null,
        public ?string $one_value = null,
        public ?string $two_value = null,
        public ?string $few_value = null,
        public ?string $many_value = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            key: (string) ($data['key'] ?? ''),
            other_value: (string) ($data['other_value'] ?? ''),
            zero_value: isset($data['zero_value']) ? (string) $data['zero_value'] : null,
            one_value: isset($data['one_value']) ? (string) $data['one_value'] : null,
            two_value: isset($data['two_value']) ? (string) $data['two_value'] : null,
            few_value: isset($data['few_value']) ? (string) $data['few_value'] : null,
            many_value: isset($data['many_value']) ? (string) $data['many_value'] : null,
        );
    }
}
