<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "upload" (layer 234), tipizzati. Wrapper di $api->upload->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Upload
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * You cannot use this method directly, use the upload, downloadToStream, downloadToFile,
     *     downloadToDir methods instead; see https://docs.madelineproto.xyz for more info
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/upload.saveFilePart.html
     *
     * @param int|null $file_id Random file identifier created by the client
     * @param int|null $file_part Numerical order of a part
     * @param string|null $bytes Binary data, content of a part
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveFilePart(
        int|null $file_id = null,
        int|null $file_part = null,
        string|null $bytes = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($file_id !== null) {
            $_args['file_id'] = $file_id;
        }
        if ($file_part !== null) {
            $_args['file_part'] = $file_part;
        }
        if ($bytes !== null) {
            $_args['bytes'] = $bytes;
        }

        return (bool) $this->mp->upload->saveFilePart(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * You cannot use this method directly, use the upload, downloadToStream, downloadToFile,
     *     downloadToDir methods instead; see https://docs.madelineproto.xyz for more info
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/upload.getFile.html
     *
     * @param Type\InputFileLocation|array $location File location
     * @param bool|null $precise Disable some checks on limit and offset values, useful for example to
     *     stream videos by keyframes
     * @param bool|null $cdn_supported Whether the current client supports [CDN
     *     downloads](https://core.telegram.org/cdn)
     * @param int|null $offset Number of bytes to be skipped
     * @param int|null $limit Number of bytes to be returned
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Upload\File
     */
    public function getFile(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation|array $location,
        bool|null $precise = null,
        bool|null $cdn_supported = null,
        int|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Upload\File
    {
        $_args = ['location' => $location];
        if ($precise !== null) {
            $_args['precise'] = $precise;
        }
        if ($cdn_supported !== null) {
            $_args['cdn_supported'] = $cdn_supported;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->upload->getFile(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Upload\File::class);
    }

    /**
     * You cannot use this method directly, use the upload, downloadToStream, downloadToFile,
     *     downloadToDir methods instead; see https://docs.madelineproto.xyz for more info
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/upload.saveBigFilePart.html
     *
     * @param int|null $file_id Random file id, created by the client
     * @param int|null $file_part Part sequence number
     * @param int|null $file_total_parts Total number of parts
     * @param string|null $bytes Binary data, part contents
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveBigFilePart(
        int|null $file_id = null,
        int|null $file_part = null,
        int|null $file_total_parts = null,
        string|null $bytes = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($file_id !== null) {
            $_args['file_id'] = $file_id;
        }
        if ($file_part !== null) {
            $_args['file_part'] = $file_part;
        }
        if ($file_total_parts !== null) {
            $_args['file_total_parts'] = $file_total_parts;
        }
        if ($bytes !== null) {
            $_args['bytes'] = $bytes;
        }

        return (bool) $this->mp->upload->saveBigFilePart(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Returns content of a web file, by proxying the request through telegram, see the [webfile
     *     docs for more info](https://core.telegram.org/api/files#downloading-webfiles).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/upload.getWebFile.html
     *
     * @param Type\InputWebFileLocation|array $location The file to download
     * @param int|null $offset Number of bytes to be skipped
     * @param int|null $limit Number of bytes to be returned
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Upload\WebFile
     */
    public function getWebFile(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputWebFileLocation|array $location,
        int|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Upload\WebFile
    {
        $_args = ['location' => $location];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->upload->getWebFile(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Upload\WebFile::class);
    }

    /**
     * You cannot use this method directly, use the upload, downloadToStream, downloadToFile,
     *     downloadToDir methods instead; see https://docs.madelineproto.xyz for more info
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/upload.getCdnFile.html
     *
     * @param string|null $file_token
     * @param int|null $offset Offset of chunk to download
     * @param int|null $limit Length of chunk to download
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Upload\CdnFile
     */
    public function getCdnFile(
        string|null $file_token = null,
        int|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Upload\CdnFile
    {
        $_args = [];
        if ($file_token !== null) {
            $_args['file_token'] = $file_token;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->upload->getCdnFile(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Upload\CdnFile::class);
    }

    /**
     * You cannot use this method directly, use the upload, downloadToStream, downloadToFile,
     *     downloadToDir methods instead; see https://docs.madelineproto.xyz for more info
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/upload.reuploadCdnFile.html
     *
     * @param string|null $file_token
     * @param string|null $request_token Request token
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\FileHash>
     */
    public function reuploadCdnFile(
        string|null $file_token = null,
        string|null $request_token = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($file_token !== null) {
            $_args['file_token'] = $file_token;
        }
        if ($request_token !== null) {
            $_args['request_token'] = $request_token;
        }

        return Hydrator::list($this->mp->upload->reuploadCdnFile(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\FileHash::class);
    }

    /**
     * You cannot use this method directly, use the upload, downloadToStream, downloadToFile,
     *     downloadToDir methods instead; see https://docs.madelineproto.xyz for more info
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/upload.getCdnFileHashes.html
     *
     * @param string|null $file_token
     * @param int|null $offset Offset from which to start getting hashes
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\FileHash>
     */
    public function getCdnFileHashes(
        string|null $file_token = null,
        int|null $offset = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($file_token !== null) {
            $_args['file_token'] = $file_token;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }

        return Hydrator::list($this->mp->upload->getCdnFileHashes(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\FileHash::class);
    }

    /**
     * You cannot use this method directly, use the upload, downloadToStream, downloadToFile,
     *     downloadToDir methods instead; see https://docs.madelineproto.xyz for more info
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/upload.getFileHashes.html
     *
     * @param Type\InputFileLocation|array $location File
     * @param int|null $offset Offset from which to get file hashes
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\FileHash>
     */
    public function getFileHashes(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation|array $location,
        int|null $offset = null,
        array $_extra = [],
    ): array
    {
        $_args = ['location' => $location];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }

        return Hydrator::list($this->mp->upload->getFileHashes(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\FileHash::class);
    }
}
