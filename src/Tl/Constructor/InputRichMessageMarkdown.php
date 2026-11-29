<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputRichMessageMarkdown attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputRichMessageMarkdown.html
 *
 * @param string $markdown
 * @param bool $rtl
 * @param bool $noautolink
 * @param list<Type\InputRichFile>|null $files
 */
final readonly class InputRichMessageMarkdown implements \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage
{
    use ConstructorTrait;

    public const TL = 'inputRichMessageMarkdown';
    public const FLAG_TRUE = ['rtl', 'noautolink'];

    public function __construct(
        public string $markdown,
        public bool $rtl = false,
        public bool $noautolink = false,
        public ?array $files = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            markdown: (string) ($data['markdown'] ?? ''),
            rtl: (bool) ($data['rtl'] ?? false),
            noautolink: (bool) ($data['noautolink'] ?? false),
            files: isset($data['files']) ? Hydrator::list($data['files'], \Bazzastyle\BazzaUserBot\Tl\Type\InputRichFile::class) : null,
        );
    }
}
