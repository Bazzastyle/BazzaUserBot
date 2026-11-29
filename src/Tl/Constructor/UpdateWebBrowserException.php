<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateWebBrowserException attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateWebBrowserException.html
 *
 * @param Type\WebDomainException $exception
 * @param bool $delete
 * @param bool|null $open_external_browser
 */
final readonly class UpdateWebBrowserException implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateWebBrowserException';
    public const FLAG_TRUE = ['delete'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\WebDomainException $exception,
        public bool $delete = false,
        public ?bool $open_external_browser = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            exception: Hydrator::object($data['exception'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WebDomainException::class),
            delete: (bool) ($data['delete'] ?? false),
            open_external_browser: isset($data['open_external_browser']) ? (bool) $data['open_external_browser'] : null,
        );
    }
}
