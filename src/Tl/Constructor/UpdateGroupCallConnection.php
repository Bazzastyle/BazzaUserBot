<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * New WebRTC parameters
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateGroupCallConnection.html
 *
 * @param Type\DataJSON $params WebRTC parameters
 * @param bool $presentation Are these parameters related to the screen capture session currently in
 *     progress?
 */
final readonly class UpdateGroupCallConnection implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateGroupCallConnection';
    public const FLAG_TRUE = ['presentation'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON $params,
        public bool $presentation = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            params: Hydrator::object($data['params'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON::class),
            presentation: (bool) ($data['presentation'] ?? false),
        );
    }
}
