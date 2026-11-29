<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputTonConnectOauthSession attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputTonConnectOauthSession.html
 *
 * @param int $session_id
 * @param string $challenge_answer
 * @param string $body
 * @param Type\WalletOwnershipProof $proof
 */
final readonly class InputTonConnectOauthSession implements \Bazzastyle\BazzaUserBot\Tl\Type\InputTonConnectOauthSession
{
    use ConstructorTrait;

    public const TL = 'inputTonConnectOauthSession';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $session_id,
        public string $challenge_answer,
        public string $body,
        public \Bazzastyle\BazzaUserBot\Tl\Type\WalletOwnershipProof $proof,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            session_id: (int) ($data['session_id'] ?? 0),
            challenge_answer: (string) ($data['challenge_answer'] ?? ''),
            body: (string) ($data['body'] ?? ''),
            proof: Hydrator::object($data['proof'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WalletOwnershipProof::class),
        );
    }
}
