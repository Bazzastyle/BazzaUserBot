<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tests;

use Bazzastyle\BazzaUserBot\Routing\Context;
use Bazzastyle\BazzaUserBot\Tl\Api;
use Bazzastyle\BazzaUserBot\Tl\Constructor\{InputMediaUploadedPhoto, InputPeerUser, InputReplyToMessage, UpdateShortSentMessage};
use Bazzastyle\BazzaUserBot\Tl\Registry;
use Bazzastyle\BazzaUserBot\Tl\Support\{Hydrator, TlException, TlObject};
use Bazzastyle\BazzaUserBot\Tl\Type\{InputPeer, Updates};
use Bazzastyle\BazzaUserBot\Update\{Update, UpdateType};
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class TlTest extends TestCase
{
    public function testConstructorRoundTrip(): void
    {
        $peer = new InputPeerUser(user_id: 1, access_hash: 2);
        self::assertSame(['_' => 'inputPeerUser', 'user_id' => 1, 'access_hash' => 2], $peer->toArray());
        self::assertSame($peer->toArray(), json_decode(json_encode($peer), true));
        self::assertEquals($peer, Hydrator::fromArray($peer->toArray()));
    }

    public function testNullsAndFalseTrueFlagsAreOmitted(): void
    {
        $reply = new InputReplyToMessage(reply_to_msg_id: 7);
        self::assertSame(['_' => 'inputReplyToMessage', 'reply_to_msg_id' => 7], $reply->toArray());

        $photo = new InputMediaUploadedPhoto(file: Hydrator::fromArray(['_' => 'inputFile', 'id' => 1, 'parts' => 1, 'name' => 'a.jpg', 'md5_checksum' => '']));
        self::assertArrayNotHasKey('spoiler', $photo->toArray());
        self::assertTrue((new InputMediaUploadedPhoto(file: $photo->file, spoiler: true))->toArray()['spoiler']);
    }

    public function testNestedObjectsAreHydratedAndSerialized(): void
    {
        $raw = ['_' => 'updateShortSentMessage', 'out' => true, 'id' => 5, 'pts' => 1, 'pts_count' => 1, 'date' => 10];
        $obj = Hydrator::object($raw, Updates::class);

        self::assertInstanceOf(UpdateShortSentMessage::class, $obj);
        self::assertTrue($obj->out);
        self::assertSame(5, $obj->id);
        self::assertEquals($raw, $obj->toArray());
    }

    public function testUnknownConstructorAndWrongTypeThrow(): void
    {
        $this->expectException(TlException::class);
        Hydrator::object(['_' => 'nonEsiste'], Updates::class);
    }

    public function testWrongTypeThrows(): void
    {
        $this->expectException(TlException::class);
        Hydrator::object(['_' => 'inputPeerUser', 'user_id' => 1, 'access_hash' => 2], Updates::class);
    }

    public function testEveryRegistryClassIsConsistent(): void
    {
        foreach (Registry::CLASSES as $tl => $class) {
            self::assertTrue(is_subclass_of($class, TlObject::class), $class);
            self::assertSame($tl, $class::TL);
        }
        self::assertGreaterThan(1500, count(Registry::CLASSES));
    }

    public function testTypedMethodSendsWireFormatAndHydratesResult(): void
    {
        $mp = new class {
            public array $calls = [];
            public function __get(string $ns): object
            {
                $calls = &$this->calls;

                return new class($ns, $calls) {
                    public function __construct(private string $ns, private array &$calls)
                    {
                    }

                    public function __call(string $method, array $args): array
                    {
                        $this->calls[] = [$this->ns . '.' . $method, $args];

                        return ['_' => 'updateShortSentMessage', 'id' => 9, 'pts' => 1, 'pts_count' => 1, 'date' => 1];
                    }
                };
            }
        };

        $api = new Api($mp);
        $res = $api->messages->sendMessage(
            peer: new InputPeerUser(user_id: 1, access_hash: 2),
            message: 'ciao',
            silent: true,
            reply_to: new InputReplyToMessage(reply_to_msg_id: 3),
        );

        self::assertInstanceOf(UpdateShortSentMessage::class, $res);
        [$name, $args] = $mp->calls[0];
        self::assertSame('messages.sendMessage', $name);
        self::assertSame(['_' => 'inputPeerUser', 'user_id' => 1, 'access_hash' => 2], $args['peer']);
        self::assertSame(['_' => 'inputReplyToMessage', 'reply_to_msg_id' => 3], $args['reply_to']);
        self::assertSame('ciao', $args['message']);
        self::assertTrue($args['silent']);
        self::assertArrayNotHasKey('random_id', $args);
        self::assertArrayNotHasKey('no_webpage', $args);
    }

    public function testContextExposesTlApi(): void
    {
        $c = new Context(new Update(new \stdClass(), UpdateType::Other), new \stdClass(), new NullLogger());
        self::assertInstanceOf(Api::class, $c->tl());
        self::assertSame($c->tl(), $c->tl());
        self::assertInstanceOf(InputPeer::class, new InputPeerUser(1, 2));
    }
}
