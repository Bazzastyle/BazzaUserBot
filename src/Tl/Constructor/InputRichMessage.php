<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputRichMessage attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputRichMessage.html
 *
 * @param list<Type\PageBlock> $blocks
 * @param bool $rtl
 * @param bool $noautolink
 * @param list<Type\InputPhoto>|null $photos
 * @param list<Type\InputDocument>|null $documents
 * @param list<Type\InputUser>|null $users
 */
final readonly class InputRichMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\InputRichMessage
{
    use ConstructorTrait;

    public const TL = 'inputRichMessage';
    public const FLAG_TRUE = ['rtl', 'noautolink'];

    public function __construct(
        public array $blocks,
        public bool $rtl = false,
        public bool $noautolink = false,
        public ?array $photos = null,
        public ?array $documents = null,
        public ?array $users = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            blocks: Hydrator::list($data['blocks'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock::class),
            rtl: (bool) ($data['rtl'] ?? false),
            noautolink: (bool) ($data['noautolink'] ?? false),
            photos: isset($data['photos']) ? Hydrator::list($data['photos'], \Bazzastyle\BazzaUserBot\Tl\Type\InputPhoto::class) : null,
            documents: isset($data['documents']) ? Hydrator::list($data['documents'], \Bazzastyle\BazzaUserBot\Tl\Type\InputDocument::class) : null,
            users: isset($data['users']) ? Hydrator::list($data['users'], \Bazzastyle\BazzaUserBot\Tl\Type\InputUser::class) : null,
        );
    }
}
