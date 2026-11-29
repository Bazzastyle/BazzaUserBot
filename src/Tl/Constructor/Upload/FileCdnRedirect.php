<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Upload;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The file must be downloaded from a CDN DC.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/upload.fileCdnRedirect.html
 *
 * @param int $dc_id [CDN DC](https://core.telegram.org/cdn) ID
 * @param string $file_token
 * @param string $encryption_key
 * @param string $encryption_iv
 * @param list<Type\FileHash> $file_hashes File hashes (see [CDN
 *     files](https://core.telegram.org/cdn))
 */
final readonly class FileCdnRedirect implements \Bazzastyle\BazzaUserBot\Tl\Type\Upload\File
{
    use ConstructorTrait;

    public const TL = 'upload.fileCdnRedirect';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $dc_id,
        public string $file_token,
        public string $encryption_key,
        public string $encryption_iv,
        public array $file_hashes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            dc_id: (int) ($data['dc_id'] ?? 0),
            file_token: (string) ($data['file_token'] ?? ''),
            encryption_key: (string) ($data['encryption_key'] ?? ''),
            encryption_iv: (string) ($data['encryption_iv'] ?? ''),
            file_hashes: Hydrator::list($data['file_hashes'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\FileHash::class),
        );
    }
}
