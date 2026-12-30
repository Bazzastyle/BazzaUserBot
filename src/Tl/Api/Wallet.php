<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "wallet" (layer 239), tipizzati. Wrapper di $api->wallet->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Wallet
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * wallet.getState parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getState.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WalletState
     */
    public function getState(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WalletState
    {
        $_args = [];

        return Hydrator::object($this->mp->wallet->getState(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WalletState::class);
    }

    /**
     * wallet.getUserAddresses parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getUserAddresses.html
     *
     * @param bool|null $force
     * @param list<Type\InputUser>|null $id
     * @param list<string>|null $addresses
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\UserAddresses
     */
    public function getUserAddresses(
        bool|null $force = null,
        array|null $id = null,
        array|null $addresses = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\UserAddresses
    {
        $_args = [];
        if ($force !== null) {
            $_args['force'] = $force;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }
        if ($addresses !== null) {
            $_args['addresses'] = $addresses;
        }

        return Hydrator::object($this->mp->wallet->getUserAddresses(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\UserAddresses::class);
    }

    /**
     * wallet.getTransactions parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getTransactions.html
     *
     * @param bool|null $inbound
     * @param bool|null $outbound
     * @param string|null $offset
     * @param int|null $limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\Transactions
     */
    public function getTransactions(
        bool|null $inbound = null,
        bool|null $outbound = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Transactions
    {
        $_args = [];
        if ($inbound !== null) {
            $_args['inbound'] = $inbound;
        }
        if ($outbound !== null) {
            $_args['outbound'] = $outbound;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->wallet->getTransactions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Transactions::class);
    }

    /**
     * wallet.getTransactionsByIDs parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getTransactionsByIDs.html
     *
     * @param list<string>|null $id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\Transactions
     */
    public function getTransactionsByIDs(
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Transactions
    {
        $_args = [];
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->wallet->getTransactionsByIDs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Transactions::class);
    }

    /**
     * wallet.getTransactionsByMsgHash parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getTransactionsByMsgHash.html
     *
     * @param list<string>|null $msg_hash
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\Transactions
     */
    public function getTransactionsByMsgHash(
        array|null $msg_hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Transactions
    {
        $_args = [];
        if ($msg_hash !== null) {
            $_args['msg_hash'] = $msg_hash;
        }

        return Hydrator::object($this->mp->wallet->getTransactionsByMsgHash(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Transactions::class);
    }

    /**
     * wallet.exportSecretPhrase parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.exportSecretPhrase.html
     *
     * @param Type\InputCheckPasswordSRP|array|null $password
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\SecretPhraseParts
     */
    public function exportSecretPhrase(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array|null $password = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\SecretPhraseParts
    {
        $_args = [];
        if ($password !== null) {
            $_args['password'] = $password;
        }

        return Hydrator::object($this->mp->wallet->exportSecretPhrase(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\SecretPhraseParts::class);
    }

    /**
     * wallet.fetchEncryptedSecretPhrasePart parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.fetchEncryptedSecretPhrasePart.html
     *
     * @param string|null $token
     * @param string|null $public_key
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\EncryptedSecretPhrasePart
     */
    public function fetchEncryptedSecretPhrasePart(
        string|null $token = null,
        string|null $public_key = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\EncryptedSecretPhrasePart
    {
        $_args = [];
        if ($token !== null) {
            $_args['token'] = $token;
        }
        if ($public_key !== null) {
            $_args['public_key'] = $public_key;
        }

        return Hydrator::object($this->mp->wallet->fetchEncryptedSecretPhrasePart(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\EncryptedSecretPhrasePart::class);
    }

    /**
     * wallet.replaceWallet parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.replaceWallet.html
     *
     * @param Type\InputWalletReplacement|array $wallet
     * @param Type\InputCheckPasswordSRP|array|null $password
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WalletState
     */
    public function replaceWallet(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputWalletReplacement|array $wallet,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array|null $password = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WalletState
    {
        $_args = ['wallet' => $wallet];
        if ($password !== null) {
            $_args['password'] = $password;
        }

        return Hydrator::object($this->mp->wallet->replaceWallet(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WalletState::class);
    }

    /**
     * wallet.disableBackup parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.disableBackup.html
     *
     * @param Type\InputCheckPasswordSRP|array|null $password
     * @param string|null $new_public_key
     * @param Type\WalletOwnershipProof|array|null $proof
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WalletState
     */
    public function disableBackup(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array|null $password = null,
        string|null $new_public_key = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\WalletOwnershipProof|array|null $proof = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WalletState
    {
        $_args = [];
        if ($password !== null) {
            $_args['password'] = $password;
        }
        if ($new_public_key !== null) {
            $_args['new_public_key'] = $new_public_key;
        }
        if ($proof !== null) {
            $_args['proof'] = $proof;
        }

        return Hydrator::object($this->mp->wallet->disableBackup(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WalletState::class);
    }

    /**
     * wallet.getBackupHolderDcs parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getBackupHolderDcs.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\Wallet\HolderDc>
     */
    public function getBackupHolderDcs(
        array $_extra = [],
    ): array
    {
        $_args = [];

        return Hydrator::list($this->mp->wallet->getBackupHolderDcs(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\HolderDc::class);
    }

    /**
     * wallet.enableBackup parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.enableBackup.html
     *
     * @param list<string>|null $parts
     * @param string|null $new_public_key
     * @param Type\WalletOwnershipProof|array|null $proof
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\WalletState
     */
    public function enableBackup(
        array|null $parts = null,
        string|null $new_public_key = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\WalletOwnershipProof|array|null $proof = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\WalletState
    {
        $_args = [];
        if ($parts !== null) {
            $_args['parts'] = $parts;
        }
        if ($new_public_key !== null) {
            $_args['new_public_key'] = $new_public_key;
        }
        if ($proof !== null) {
            $_args['proof'] = $proof;
        }

        return Hydrator::object($this->mp->wallet->enableBackup(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\WalletState::class);
    }

    /**
     * wallet.getProofChallenge parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getProofChallenge.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\ProofChallenge
     */
    public function getProofChallenge(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\ProofChallenge
    {
        $_args = [];

        return Hydrator::object($this->mp->wallet->getProofChallenge(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\ProofChallenge::class);
    }

    /**
     * wallet.sendTransfer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.sendTransfer.html
     *
     * @param Type\InputUser|int|string|array|object $user_id
     * @param string|null $data_normal
     * @param string|null $data_gasless
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendTransfer(
        int|string|array|object $user_id,
        string|null $data_normal = null,
        string|null $data_gasless = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['user_id' => $user_id];
        if ($data_normal !== null) {
            $_args['data_normal'] = $data_normal;
        }
        if ($data_gasless !== null) {
            $_args['data_gasless'] = $data_gasless;
        }

        return Hydrator::object($this->mp->wallet->sendTransfer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * wallet.getGaslessInfo parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getGaslessInfo.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function getGaslessInfo(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];

        return Hydrator::object($this->mp->wallet->getGaslessInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * wallet.getExistingWaltBalance parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getExistingWaltBalance.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\ExistingBalance
     */
    public function getExistingWaltBalance(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\ExistingBalance
    {
        $_args = [];

        return Hydrator::object($this->mp->wallet->getExistingWaltBalance(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\ExistingBalance::class);
    }

    /**
     * wallet.getNfts parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getNfts.html
     *
     * @param string|null $offset
     * @param int|null $limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\NftItems
     */
    public function getNfts(
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItems
    {
        $_args = [];
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->wallet->getNfts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItems::class);
    }

    /**
     * wallet.tonConnectCreateSession parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.tonConnectCreateSession.html
     *
     * @param string|null $dapp_client_id
     * @param string|null $manifest_url
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\TonConnectSession
     */
    public function tonConnectCreateSession(
        string|null $dapp_client_id = null,
        string|null $manifest_url = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectSession
    {
        $_args = [];
        if ($dapp_client_id !== null) {
            $_args['dapp_client_id'] = $dapp_client_id;
        }
        if ($manifest_url !== null) {
            $_args['manifest_url'] = $manifest_url;
        }

        return Hydrator::object($this->mp->wallet->tonConnectCreateSession(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectSession::class);
    }

    /**
     * wallet.tonConnectRegisterKey parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.tonConnectRegisterKey.html
     *
     * @param int|null $session_id
     * @param string|null $client_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\TonConnectChallenge
     */
    public function tonConnectRegisterKey(
        int|null $session_id = null,
        string|null $client_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\TonConnectChallenge
    {
        $_args = [];
        if ($session_id !== null) {
            $_args['session_id'] = $session_id;
        }
        if ($client_id !== null) {
            $_args['client_id'] = $client_id;
        }

        return Hydrator::object($this->mp->wallet->tonConnectRegisterKey(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\TonConnectChallenge::class);
    }

    /**
     * wallet.tonConnectSubmitConnectResult parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.tonConnectSubmitConnectResult.html
     *
     * @param bool|null $error
     * @param int|null $session_id
     * @param string|null $challenge_answer
     * @param string|null $body
     * @param string|null $trace_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function tonConnectSubmitConnectResult(
        bool|null $error = null,
        int|null $session_id = null,
        string|null $challenge_answer = null,
        string|null $body = null,
        string|null $trace_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($error !== null) {
            $_args['error'] = $error;
        }
        if ($session_id !== null) {
            $_args['session_id'] = $session_id;
        }
        if ($challenge_answer !== null) {
            $_args['challenge_answer'] = $challenge_answer;
        }
        if ($body !== null) {
            $_args['body'] = $body;
        }
        if ($trace_id !== null) {
            $_args['trace_id'] = $trace_id;
        }

        return (bool) $this->mp->wallet->tonConnectSubmitConnectResult(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * wallet.tonConnectGetPending parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.tonConnectGetPending.html
     *
     * @param string|null $dapp_client_id
     * @param int|null $session_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\TonConnectPending
     */
    public function tonConnectGetPending(
        string|null $dapp_client_id = null,
        int|null $session_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\TonConnectPending
    {
        $_args = [];
        if ($dapp_client_id !== null) {
            $_args['dapp_client_id'] = $dapp_client_id;
        }
        if ($session_id !== null) {
            $_args['session_id'] = $session_id;
        }

        return Hydrator::object($this->mp->wallet->tonConnectGetPending(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\TonConnectPending::class);
    }

    /**
     * wallet.tonConnectClaimRequest parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.tonConnectClaimRequest.html
     *
     * @param bool|null $declined
     * @param int|null $session_id
     * @param int|null $msg_id
     * @param string|null $app_request_id
     * @param string|null $challenge_answer
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function tonConnectClaimRequest(
        bool|null $declined = null,
        int|null $session_id = null,
        int|null $msg_id = null,
        string|null $app_request_id = null,
        string|null $challenge_answer = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($declined !== null) {
            $_args['declined'] = $declined;
        }
        if ($session_id !== null) {
            $_args['session_id'] = $session_id;
        }
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($app_request_id !== null) {
            $_args['app_request_id'] = $app_request_id;
        }
        if ($challenge_answer !== null) {
            $_args['challenge_answer'] = $challenge_answer;
        }

        return (bool) $this->mp->wallet->tonConnectClaimRequest(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * wallet.tonConnectSubmitResponse parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.tonConnectSubmitResponse.html
     *
     * @param int|null $session_id
     * @param int|null $msg_id
     * @param string|null $body
     * @param string|null $trace_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function tonConnectSubmitResponse(
        int|null $session_id = null,
        int|null $msg_id = null,
        string|null $body = null,
        string|null $trace_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($session_id !== null) {
            $_args['session_id'] = $session_id;
        }
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }
        if ($body !== null) {
            $_args['body'] = $body;
        }
        if ($trace_id !== null) {
            $_args['trace_id'] = $trace_id;
        }

        return (bool) $this->mp->wallet->tonConnectSubmitResponse(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * wallet.tonConnectNextEventId parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.tonConnectNextEventId.html
     *
     * @param int|null $session_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\TonConnectNextEventId
     */
    public function tonConnectNextEventId(
        int|null $session_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectNextEventId
    {
        $_args = [];
        if ($session_id !== null) {
            $_args['session_id'] = $session_id;
        }

        return Hydrator::object($this->mp->wallet->tonConnectNextEventId(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\TonConnectNextEventId::class);
    }

    /**
     * wallet.tonConnectCloseSession parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.tonConnectCloseSession.html
     *
     * @param int|null $session_id
     * @param string|null $body
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function tonConnectCloseSession(
        int|null $session_id = null,
        string|null $body = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($session_id !== null) {
            $_args['session_id'] = $session_id;
        }
        if ($body !== null) {
            $_args['body'] = $body;
        }

        return (bool) $this->mp->wallet->tonConnectCloseSession(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * wallet.tonConnectGetSessions parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.tonConnectGetSessions.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\TonConnectSessions
     */
    public function tonConnectGetSessions(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\TonConnectSessions
    {
        $_args = [];

        return Hydrator::object($this->mp->wallet->tonConnectGetSessions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\TonConnectSessions::class);
    }

    /**
     * wallet.setCardStickers parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.setCardStickers.html
     *
     * @param list<Type\InputWalletCardSticker>|null $stickers
     * @param string|null $bg_nft_address
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\Card
     */
    public function setCardStickers(
        array|null $stickers = null,
        string|null $bg_nft_address = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Card
    {
        $_args = [];
        if ($stickers !== null) {
            $_args['stickers'] = $stickers;
        }
        if ($bg_nft_address !== null) {
            $_args['bg_nft_address'] = $bg_nft_address;
        }

        return Hydrator::object($this->mp->wallet->setCardStickers(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Card::class);
    }

    /**
     * wallet.getStakingInfo parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.getStakingInfo.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\StakingInfo
     */
    public function getStakingInfo(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\StakingInfo
    {
        $_args = [];

        return Hydrator::object($this->mp->wallet->getStakingInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\StakingInfo::class);
    }

    /**
     * wallet.stake parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.stake.html
     *
     * @param bool|null $stake_all
     * @param int|null $amount
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\StakingPrepared
     */
    public function stake(
        bool|null $stake_all = null,
        int|null $amount = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\StakingPrepared
    {
        $_args = [];
        if ($stake_all !== null) {
            $_args['stake_all'] = $stake_all;
        }
        if ($amount !== null) {
            $_args['amount'] = $amount;
        }

        return Hydrator::object($this->mp->wallet->stake(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\StakingPrepared::class);
    }

    /**
     * wallet.unstake parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/wallet.unstake.html
     *
     * @param bool|null $withdraw_all
     * @param int|null $amount
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Wallet\StakingPrepared
     */
    public function unstake(
        bool|null $withdraw_all = null,
        int|null $amount = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\StakingPrepared
    {
        $_args = [];
        if ($withdraw_all !== null) {
            $_args['withdraw_all'] = $withdraw_all;
        }
        if ($amount !== null) {
            $_args['amount'] = $amount;
        }

        return Hydrator::object($this->mp->wallet->unstake(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\StakingPrepared::class);
    }
}
