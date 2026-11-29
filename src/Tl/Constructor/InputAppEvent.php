<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Event that occurred in the application.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputAppEvent.html
 *
 * @param float $time Client's exact timestamp for the event
 * @param string $type Type of event
 * @param int $peer Arbitrary numeric value for more convenient selection of certain event types, or
 *     events referring to a certain object
 * @param Type\JSONValue $data Details of the event
 */
final readonly class InputAppEvent implements \Bazzastyle\BazzaUserBot\Tl\Type\InputAppEvent
{
    use ConstructorTrait;

    public const TL = 'inputAppEvent';
    public const FLAG_TRUE = [];

    public function __construct(
        public float $time,
        public string $type,
        public int $peer,
        public \Bazzastyle\BazzaUserBot\Tl\Type\JSONValue $data,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            time: (float) ($data['time'] ?? 0),
            type: (string) ($data['type'] ?? ''),
            peer: (int) ($data['peer'] ?? 0),
            data: Hydrator::object($data['data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\JSONValue::class),
        );
    }
}
