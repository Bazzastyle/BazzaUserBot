<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Upload;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The file was cleared from the temporary RAM cache of the CDN and has to be re-uploaded.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/upload.cdnFileReuploadNeeded.html
 *
 * @param string $request_token Request token (see [CDN](https://core.telegram.org/cdn))
 */
final readonly class CdnFileReuploadNeeded implements \Bazzastyle\BazzaUserBot\Tl\Type\Upload\CdnFile
{
    use ConstructorTrait;

    public const TL = 'upload.cdnFileReuploadNeeded';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $request_token,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            request_token: (string) ($data['request_token'] ?? ''),
        );
    }
}
