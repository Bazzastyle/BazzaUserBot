<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Api;

use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Metodi TL del namespace "payments" (layer 239), tipizzati. Wrapper di $api->payments->...
 * di MadelineProto: accetta e restituisce oggetti di Tl\Type / Tl\Constructor.
 */
final class Payments
{
    public function __construct(private readonly object $mp)
    {
    }

    /**
     * Get a payment form
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getPaymentForm.html
     *
     * @param Type\InputInvoice|array $invoice Invoice
     * @param Type\DataJSON|array|null $theme_params [Theme parameters
     *     »](https://core.telegram.org/api/bots/webapps#theme-parameters)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\PaymentForm
     */
    public function getPaymentForm(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice|array $invoice,
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array|null $theme_params = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentForm
    {
        $_args = ['invoice' => $invoice];
        if ($theme_params !== null) {
            $_args['theme_params'] = $theme_params;
        }

        return Hydrator::object($this->mp->payments->getPaymentForm(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentForm::class);
    }

    /**
     * Get payment receipt
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getPaymentReceipt.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer where the payment receipt was sent
     * @param int|null $msg_id Message ID of receipt
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\PaymentReceipt
     */
    public function getPaymentReceipt(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentReceipt
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->payments->getPaymentReceipt(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentReceipt::class);
    }

    /**
     * Submit requested order information for validation
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.validateRequestedInfo.html
     *
     * @param Type\InputInvoice|array $invoice Invoice
     * @param Type\PaymentRequestedInfo|array $info Requested order information
     * @param bool|null $save Save order information to re-use it for future orders
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\ValidatedRequestedInfo
     */
    public function validateRequestedInfo(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice|array $invoice,
        \Bazzastyle\BazzaUserBot\Tl\Type\PaymentRequestedInfo|array $info,
        bool|null $save = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ValidatedRequestedInfo
    {
        $_args = ['invoice' => $invoice, 'info' => $info];
        if ($save !== null) {
            $_args['save'] = $save;
        }

        return Hydrator::object($this->mp->payments->validateRequestedInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ValidatedRequestedInfo::class);
    }

    /**
     * Send compiled payment form
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.sendPaymentForm.html
     *
     * @param Type\InputInvoice|array $invoice Invoice
     * @param Type\InputPaymentCredentials|array $credentials Payment credentials
     * @param int|null $form_id Form ID
     * @param string|null $requested_info_id ID of saved and validated [order
     *     info](https://docs.madelineproto.xyz/API_docs/constructors/payments.validatedRequestedInfo.html)
     * @param string|null $shipping_option_id Chosen shipping option ID
     * @param int|null $tip_amount Tip, in the smallest units of the currency (integer, not
     *     float/double). For example, for a price of `US$ 1.45` pass `amount =
     *     145`. See the exp parameter in
     *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json),
     *     it shows the number of digits past the decimal point for each
     *     currency (2 for the majority of currencies).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\PaymentResult
     */
    public function sendPaymentForm(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice|array $invoice,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputPaymentCredentials|array $credentials,
        int|null $form_id = null,
        string|null $requested_info_id = null,
        string|null $shipping_option_id = null,
        int|null $tip_amount = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentResult
    {
        $_args = ['invoice' => $invoice, 'credentials' => $credentials];
        if ($form_id !== null) {
            $_args['form_id'] = $form_id;
        }
        if ($requested_info_id !== null) {
            $_args['requested_info_id'] = $requested_info_id;
        }
        if ($shipping_option_id !== null) {
            $_args['shipping_option_id'] = $shipping_option_id;
        }
        if ($tip_amount !== null) {
            $_args['tip_amount'] = $tip_amount;
        }

        return Hydrator::object($this->mp->payments->sendPaymentForm(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentResult::class);
    }

    /**
     * Get saved payment information
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getSavedInfo.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\SavedInfo
     */
    public function getSavedInfo(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SavedInfo
    {
        $_args = [];

        return Hydrator::object($this->mp->payments->getSavedInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SavedInfo::class);
    }

    /**
     * Clear saved payment information
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.clearSavedInfo.html
     *
     * @param bool|null $credentials Remove saved payment credentials
     * @param bool|null $info Clear the last order settings saved by the user
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function clearSavedInfo(
        bool|null $credentials = null,
        bool|null $info = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($credentials !== null) {
            $_args['credentials'] = $credentials;
        }
        if ($info !== null) {
            $_args['info'] = $info;
        }

        return (bool) $this->mp->payments->clearSavedInfo(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get info about a credit card
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getBankCardData.html
     *
     * @param string|null $number Credit card number
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\BankCardData
     */
    public function getBankCardData(
        string|null $number = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\BankCardData
    {
        $_args = [];
        if ($number !== null) {
            $_args['number'] = $number;
        }

        return Hydrator::object($this->mp->payments->getBankCardData(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\BankCardData::class);
    }

    /**
     * Generate an [invoice deep link](https://core.telegram.org/api/links#invoice-links)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.exportInvoice.html
     *
     * @param Type\InputMedia|array|object $invoice_media Invoice
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\ExportedInvoice
     */
    public function exportInvoice(
        array|object $invoice_media,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ExportedInvoice
    {
        $_args = ['invoice_media' => $invoice_media];

        return Hydrator::object($this->mp->payments->exportInvoice(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ExportedInvoice::class);
    }

    /**
     * Informs server about a purchase made through the App Store: for official applications only.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.assignAppStoreTransaction.html
     *
     * @param Type\InputStorePaymentPurpose|array $purpose Payment purpose
     * @param string|null $receipt Receipt
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function assignAppStoreTransaction(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose|array $purpose,
        string|null $receipt = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['purpose' => $purpose];
        if ($receipt !== null) {
            $_args['receipt'] = $receipt;
        }

        return Hydrator::object($this->mp->payments->assignAppStoreTransaction(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Informs server about a purchase made through the Play Store: for official applications only.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.assignPlayMarketTransaction.html
     *
     * @param Type\DataJSON|array $receipt Receipt
     * @param Type\InputStorePaymentPurpose|array $purpose Payment purpose
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function assignPlayMarketTransaction(
        \Bazzastyle\BazzaUserBot\Tl\Type\DataJSON|array $receipt,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose|array $purpose,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['receipt' => $receipt, 'purpose' => $purpose];

        return Hydrator::object($this->mp->payments->assignPlayMarketTransaction(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Obtain a list of Telegram Premium [giveaway/gift code
     *     »](https://core.telegram.org/api/giveaways) options.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getPremiumGiftCodeOptions.html
     *
     * @param Type\InputPeer|int|string|array|object|null $boost_peer The channel that will start the
     *     giveaway
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\PremiumGiftCodeOption>
     */
    public function getPremiumGiftCodeOptions(
        int|string|array|object|null $boost_peer = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($boost_peer !== null) {
            $_args['boost_peer'] = $boost_peer;
        }

        return Hydrator::list($this->mp->payments->getPremiumGiftCodeOptions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\PremiumGiftCodeOption::class);
    }

    /**
     * Obtain information about a [Telegram Premium giftcode
     *     »](https://core.telegram.org/api/giveaways)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.checkGiftCode.html
     *
     * @param string|null $slug The giftcode to check
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\CheckedGiftCode
     */
    public function checkGiftCode(
        string|null $slug = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\CheckedGiftCode
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return Hydrator::object($this->mp->payments->checkGiftCode(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\CheckedGiftCode::class);
    }

    /**
     * Apply a [Telegram Premium giftcode »](https://core.telegram.org/api/giveaways)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.applyGiftCode.html
     *
     * @param string|null $slug The code to apply
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function applyGiftCode(
        string|null $slug = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return Hydrator::object($this->mp->payments->applyGiftCode(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Obtain information about a [Telegram Premium giveaway
     *     »](https://core.telegram.org/api/giveaways).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getGiveawayInfo.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer where the giveaway was posted.
     * @param int|null $msg_id Message ID of the
     *     [messageActionGiveawayLaunch](https://docs.madelineproto.xyz/API_docs/constructors/messageActionGiveawayLaunch.html)
     *     service message
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\GiveawayInfo
     */
    public function getGiveawayInfo(
        int|string|array|object $peer,
        int|null $msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\GiveawayInfo
    {
        $_args = ['peer' => $peer];
        if ($msg_id !== null) {
            $_args['msg_id'] = $msg_id;
        }

        return Hydrator::object($this->mp->payments->getGiveawayInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\GiveawayInfo::class);
    }

    /**
     * Launch a [prepaid giveaway »](https://core.telegram.org/api/giveaways).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.launchPrepaidGiveaway.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer where to launch the giveaway.
     * @param Type\InputStorePaymentPurpose|array $purpose Giveway parameters
     * @param int|null $giveaway_id The prepaid giveaway ID.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function launchPrepaidGiveaway(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose|array $purpose,
        int|null $giveaway_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'purpose' => $purpose];
        if ($giveaway_id !== null) {
            $_args['giveaway_id'] = $giveaway_id;
        }

        return Hydrator::object($this->mp->payments->launchPrepaidGiveaway(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Obtain a list of [Telegram Stars topup options
     *     »](https://core.telegram.org/api/stars#buying-or-gifting-stars) as
     *     [starsTopupOption](https://docs.madelineproto.xyz/API_docs/constructors/starsTopupOption.html)
     *     constructors.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsTopupOptions.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\StarsTopupOption>
     */
    public function getStarsTopupOptions(
        array $_extra = [],
    ): array
    {
        $_args = [];

        return Hydrator::list($this->mp->payments->getStarsTopupOptions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\StarsTopupOption::class);
    }

    /**
     * Get the current [Telegram Stars balance](https://core.telegram.org/api/stars) of the current
     *     account (with
     *     peer=[inputPeerSelf](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerSelf.html)),
     *     or the stars balance of the bot specified in `peer`.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsStatus.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer of which to get the balance.
     * @param bool|null $ton If set, returns the channel/ad revenue balance in nanotons.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarsStatus
     */
    public function getStarsStatus(
        int|string|array|object $peer,
        bool|null $ton = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsStatus
    {
        $_args = ['peer' => $peer];
        if ($ton !== null) {
            $_args['ton'] = $ton;
        }

        return Hydrator::object($this->mp->payments->getStarsStatus(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsStatus::class);
    }

    /**
     * Fetch [Telegram Stars
     *     transactions](https://core.telegram.org/api/stars#balance-and-transaction-history).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsTransactions.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Fetch the transaction history of the peer
     *     ([inputPeerSelf](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerSelf.html)
     *     or a bot we own).
     * @param bool|null $inbound If set, fetches only incoming transactions.
     * @param bool|null $outbound If set, fetches only outgoing transactions.
     * @param bool|null $ascending Return transactions in ascending order by date (instead of descending
     *     order by date).
     * @param bool|null $ton If set, returns the channel/ad revenue transactions in nanotons, instead.
     * @param string|null $subscription_id If set, fetches only transactions for the specified [Telegram
     *     Star subscription
     *     »](https://core.telegram.org/api/stars#star-subscriptions).
     * @param string|null $offset [Offset for pagination, obtained from the returned `next_offset`,
     *     initially an empty string »](https://core.telegram.org/api/offsets).
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarsStatus
     */
    public function getStarsTransactions(
        int|string|array|object $peer,
        bool|null $inbound = null,
        bool|null $outbound = null,
        bool|null $ascending = null,
        bool|null $ton = null,
        string|null $subscription_id = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsStatus
    {
        $_args = ['peer' => $peer];
        if ($inbound !== null) {
            $_args['inbound'] = $inbound;
        }
        if ($outbound !== null) {
            $_args['outbound'] = $outbound;
        }
        if ($ascending !== null) {
            $_args['ascending'] = $ascending;
        }
        if ($ton !== null) {
            $_args['ton'] = $ton;
        }
        if ($subscription_id !== null) {
            $_args['subscription_id'] = $subscription_id;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->payments->getStarsTransactions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsStatus::class);
    }

    /**
     * Make a payment using [Telegram Stars, see here
     *     »](https://core.telegram.org/api/stars#using-stars) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.sendStarsForm.html
     *
     * @param Type\InputInvoice|array $invoice Invoice
     * @param int|null $form_id Payment form ID
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\PaymentResult
     */
    public function sendStarsForm(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice|array $invoice,
        int|null $form_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentResult
    {
        $_args = ['invoice' => $invoice];
        if ($form_id !== null) {
            $_args['form_id'] = $form_id;
        }

        return Hydrator::object($this->mp->payments->sendStarsForm(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\PaymentResult::class);
    }

    /**
     * Refund a [Telegram Stars](https://core.telegram.org/api/stars) transaction, see [here
     *     »](https://core.telegram.org/api/payments#6-refunds) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.refundStarsCharge.html
     *
     * @param Type\InputUser|int|string|array|object $user_id User to refund.
     * @param string|null $charge_id Transaction ID.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function refundStarsCharge(
        int|string|array|object $user_id,
        string|null $charge_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['user_id' => $user_id];
        if ($charge_id !== null) {
            $_args['charge_id'] = $charge_id;
        }

        return Hydrator::object($this->mp->payments->refundStarsCharge(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Get [Telegram Star revenue statistics »](https://core.telegram.org/api/stars).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsRevenueStats.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Get statistics for the specified bot, channel
     *     or ourselves
     *     ([inputPeerSelf](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerSelf.html)).
     * @param bool|null $dark Whether to enable dark theme for graph colors
     * @param bool|null $ton If set, fetches channel/bot ad revenue statistics in TON.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarsRevenueStats
     */
    public function getStarsRevenueStats(
        int|string|array|object $peer,
        bool|null $dark = null,
        bool|null $ton = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsRevenueStats
    {
        $_args = ['peer' => $peer];
        if ($dark !== null) {
            $_args['dark'] = $dark;
        }
        if ($ton !== null) {
            $_args['ton'] = $ton;
        }

        return Hydrator::object($this->mp->payments->getStarsRevenueStats(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsRevenueStats::class);
    }

    /**
     * Withdraw funds from a channel or bot's [star balance
     *     »](https://core.telegram.org/api/stars#withdrawing-revenue).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsRevenueWithdrawalUrl.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Channel or bot from which to withdraw funds.
     * @param Type\InputCheckPasswordSRP|array $password 2FA password, see [here
     *     »](https://core.telegram.org/api/srp#using-the-2fa-password)
     *     for more info.
     * @param bool|null $ton If set, withdraws channel/ad revenue in TON.
     * @param int|null $amount The amount of stars or nanotons to withdraw.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarsRevenueWithdrawalUrl
     */
    public function getStarsRevenueWithdrawalUrl(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\InputCheckPasswordSRP|array $password,
        bool|null $ton = null,
        int|null $amount = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsRevenueWithdrawalUrl
    {
        $_args = ['peer' => $peer, 'password' => $password];
        if ($ton !== null) {
            $_args['ton'] = $ton;
        }
        if ($amount !== null) {
            $_args['amount'] = $amount;
        }

        return Hydrator::object($this->mp->payments->getStarsRevenueWithdrawalUrl(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsRevenueWithdrawalUrl::class);
    }

    /**
     * Returns a URL for a Telegram Ad platform account that can be used to set up advertisements
     *     for channel/bot in `peer`, paid using the Telegram Stars owned by the specified `peer`, see
     *     [here »](https://core.telegram.org/api/stars#paying-for-ads) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsRevenueAdsAccountUrl.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Channel or bot that owns the stars.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarsRevenueAdsAccountUrl
     */
    public function getStarsRevenueAdsAccountUrl(
        int|string|array|object $peer,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsRevenueAdsAccountUrl
    {
        $_args = ['peer' => $peer];

        return Hydrator::object($this->mp->payments->getStarsRevenueAdsAccountUrl(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsRevenueAdsAccountUrl::class);
    }

    /**
     * Obtain info about [Telegram Star transactions
     *     »](https://core.telegram.org/api/stars#balance-and-transaction-history) using specific
     *     transaction IDs.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsTransactionsByID.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Channel or bot.
     * @param bool|null $ton If set, returns channel/bot ad revenue transactions in nanotons.
     * @param list<Type\InputStarsTransaction>|null $id Transaction IDs.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarsStatus
     */
    public function getStarsTransactionsByID(
        int|string|array|object $peer,
        bool|null $ton = null,
        array|null $id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsStatus
    {
        $_args = ['peer' => $peer];
        if ($ton !== null) {
            $_args['ton'] = $ton;
        }
        if ($id !== null) {
            $_args['id'] = $id;
        }

        return Hydrator::object($this->mp->payments->getStarsTransactionsByID(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsStatus::class);
    }

    /**
     * Obtain a list of [Telegram Stars gift options
     *     »](https://core.telegram.org/api/stars#buying-or-gifting-stars) as
     *     [starsGiftOption](https://docs.madelineproto.xyz/API_docs/constructors/starsGiftOption.html)
     *     constructors.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsGiftOptions.html
     *
     * @param Type\InputUser|int|string|array|object|null $user_id Receiver of the gift (optional).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\StarsGiftOption>
     */
    public function getStarsGiftOptions(
        int|string|array|object|null $user_id = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($user_id !== null) {
            $_args['user_id'] = $user_id;
        }

        return Hydrator::list($this->mp->payments->getStarsGiftOptions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\StarsGiftOption::class);
    }

    /**
     * Obtain a list of active, expired or cancelled [Telegram Star subscriptions
     *     »](https://core.telegram.org/api/invites#paid-invite-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsSubscriptions.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Always pass
     *     [inputPeerSelf](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerSelf.html).
     * @param bool|null $missing_balance Whether to return only subscriptions expired due to an
     *     excessively low Telegram Star balance.
     * @param string|null $offset Offset for pagination, taken from
     *     [payments.starsStatus](https://docs.madelineproto.xyz/API_docs/constructors/payments.starsStatus.html).`subscriptions_next_offset`.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarsStatus
     */
    public function getStarsSubscriptions(
        int|string|array|object $peer,
        bool|null $missing_balance = null,
        string|null $offset = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsStatus
    {
        $_args = ['peer' => $peer];
        if ($missing_balance !== null) {
            $_args['missing_balance'] = $missing_balance;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }

        return Hydrator::object($this->mp->payments->getStarsSubscriptions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsStatus::class);
    }

    /**
     * Activate or deactivate a [Telegram Star subscription
     *     »](https://core.telegram.org/api/invites#paid-invite-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.changeStarsSubscription.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Always pass
     *     [inputPeerSelf](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerSelf.html).
     * @param string|null $subscription_id ID of the subscription.
     * @param bool|null $canceled Whether to cancel or reactivate the subscription.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function changeStarsSubscription(
        int|string|array|object $peer,
        string|null $subscription_id = null,
        bool|null $canceled = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($subscription_id !== null) {
            $_args['subscription_id'] = $subscription_id;
        }
        if ($canceled !== null) {
            $_args['canceled'] = $canceled;
        }

        return (bool) $this->mp->payments->changeStarsSubscription(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Re-join a private channel associated to an active [Telegram Star subscription
     *     »](https://core.telegram.org/api/invites#paid-invite-links).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.fulfillStarsSubscription.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Always pass
     *     [inputPeerSelf](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerSelf.html).
     * @param string|null $subscription_id ID of the subscription.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function fulfillStarsSubscription(
        int|string|array|object $peer,
        string|null $subscription_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($subscription_id !== null) {
            $_args['subscription_id'] = $subscription_id;
        }

        return (bool) $this->mp->payments->fulfillStarsSubscription(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch a list of [star giveaway options
     *     »](https://core.telegram.org/api/giveaways#star-giveaways).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarsGiveawayOptions.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\StarsGiveawayOption>
     */
    public function getStarsGiveawayOptions(
        array $_extra = [],
    ): array
    {
        $_args = [];

        return Hydrator::list($this->mp->payments->getStarsGiveawayOptions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\StarsGiveawayOption::class);
    }

    /**
     * Get a list of available [gifts, see here »](https://core.telegram.org/api/gifts) for more
     *     info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarGifts.html
     *
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGifts
     */
    public function getStarGifts(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGifts
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->payments->getStarGifts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGifts::class);
    }

    /**
     * Display or remove a [received gift »](https://core.telegram.org/api/gifts) from our profile.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.saveStarGift.html
     *
     * @param Type\InputSavedStarGift|array $stargift The gift to display or remove.
     * @param bool|null $unsave If set, hides the gift from our profile.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function saveStarGift(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift|array $stargift,
        bool|null $unsave = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['stargift' => $stargift];
        if ($unsave !== null) {
            $_args['unsave'] = $unsave;
        }

        return (bool) $this->mp->payments->saveStarGift(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Convert a [received gift »](https://core.telegram.org/api/gifts) into Telegram Stars: this
     *     will permanently destroy the gift, converting it into
     *     [starGift](https://docs.madelineproto.xyz/API_docs/constructors/starGift.html).`convert_stars`
     *     [Telegram Stars](https://core.telegram.org/api/stars), added to the user's balance.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.convertStarGift.html
     *
     * @param Type\InputSavedStarGift|array $stargift The gift to convert.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function convertStarGift(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift|array $stargift,
        array $_extra = [],
    ): bool
    {
        $_args = ['stargift' => $stargift];

        return (bool) $this->mp->payments->convertStarGift(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Cancel a [bot subscription](https://core.telegram.org/api/subscriptions#bot-subscriptions)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.botCancelStarsSubscription.html
     *
     * @param Type\InputUser|int|string|array|object $user_id The ID of the user whose subscription
     *     should be (un)cancelled
     * @param bool|null $restore If **not** set, disables autorenewal of the subscriptions, and prevents
     *     the user from reactivating the subscription once the current period
     *     expires: a subscription cancelled by the bot will have the
     *     [starsSubscription](https://docs.madelineproto.xyz/API_docs/constructors/starsSubscription.html).`bot_canceled`
     *     flag set. The bot can can partially undo this operation by setting this
     *     flag: this will allow the user to reactivate the subscription.
     * @param string|null $charge_id The `provider_charge_id` from the
     *     [messageActionPaymentSentMe](https://docs.madelineproto.xyz/API_docs/constructors/messageActionPaymentSentMe.html)
     *     service message sent to the bot for the first subscription payment.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function botCancelStarsSubscription(
        int|string|array|object $user_id,
        bool|null $restore = null,
        string|null $charge_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['user_id' => $user_id];
        if ($restore !== null) {
            $_args['restore'] = $restore;
        }
        if ($charge_id !== null) {
            $_args['charge_id'] = $charge_id;
        }

        return (bool) $this->mp->payments->botCancelStarsSubscription(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetch all affiliations we have created for a certain peer
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getConnectedStarRefBots.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The affiliated peer
     * @param int|null $offset_date If set, returns only results older than the specified unixtime
     * @param string|null $offset_link Offset for [pagination](https://core.telegram.org/api/offsets),
     *     taken from the last returned
     *     [connectedBotStarRef](https://docs.madelineproto.xyz/API_docs/constructors/connectedBotStarRef.html).`url`
     *     (initially empty)
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\ConnectedStarRefBots
     */
    public function getConnectedStarRefBots(
        int|string|array|object $peer,
        int|null $offset_date = null,
        string|null $offset_link = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ConnectedStarRefBots
    {
        $_args = ['peer' => $peer];
        if ($offset_date !== null) {
            $_args['offset_date'] = $offset_date;
        }
        if ($offset_link !== null) {
            $_args['offset_link'] = $offset_link;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->payments->getConnectedStarRefBots(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ConnectedStarRefBots::class);
    }

    /**
     * Fetch info about a specific [bot affiliation
     *     »](https://core.telegram.org/api/bots/referrals)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getConnectedStarRefBot.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The affiliated peer
     * @param Type\InputUser|int|string|array|object $bot The bot that offers the affiliate program
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\ConnectedStarRefBots
     */
    public function getConnectedStarRefBot(
        int|string|array|object $peer,
        int|string|array|object $bot,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ConnectedStarRefBots
    {
        $_args = ['peer' => $peer, 'bot' => $bot];

        return Hydrator::object($this->mp->payments->getConnectedStarRefBot(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ConnectedStarRefBots::class);
    }

    /**
     * Obtain a list of suggested [mini apps](https://core.telegram.org/api/bots/webapps) with
     *     available [affiliate programs](https://core.telegram.org/api/bots/referrals)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getSuggestedStarRefBots.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer that will become the affiliate: star
     *     commissions will be transferred to this
     *     peer's star balance.
     * @param bool|null $order_by_revenue If set, orders results by the expected revenue
     * @param bool|null $order_by_date If set, orders results by the creation date of the affiliate
     *     program
     * @param string|null $offset Offset for pagination, taken from
     *     [payments.suggestedStarRefBots](https://docs.madelineproto.xyz/API_docs/constructors/payments.suggestedStarRefBots.html).`next_offset`,
     *     initially empty.
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\SuggestedStarRefBots
     */
    public function getSuggestedStarRefBots(
        int|string|array|object $peer,
        bool|null $order_by_revenue = null,
        bool|null $order_by_date = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SuggestedStarRefBots
    {
        $_args = ['peer' => $peer];
        if ($order_by_revenue !== null) {
            $_args['order_by_revenue'] = $order_by_revenue;
        }
        if ($order_by_date !== null) {
            $_args['order_by_date'] = $order_by_date;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->payments->getSuggestedStarRefBots(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SuggestedStarRefBots::class);
    }

    /**
     * Join a bot's [affiliate program, becoming an affiliate
     *     »](https://core.telegram.org/api/bots/referrals#becoming-an-affiliate)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.connectStarRefBot.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer that will become the affiliate: star
     *     commissions will be transferred to this
     *     peer's star balance.
     * @param Type\InputUser|int|string|array|object $bot The bot that offers the affiliate program
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\ConnectedStarRefBots
     */
    public function connectStarRefBot(
        int|string|array|object $peer,
        int|string|array|object $bot,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ConnectedStarRefBots
    {
        $_args = ['peer' => $peer, 'bot' => $bot];

        return Hydrator::object($this->mp->payments->connectStarRefBot(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ConnectedStarRefBots::class);
    }

    /**
     * Leave a bot's [affiliate program
     *     »](https://core.telegram.org/api/bots/referrals#becoming-an-affiliate)
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.editConnectedStarRefBot.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer that was affiliated
     * @param bool|null $revoked If set, leaves the bot's affiliate program
     * @param string|null $link The affiliate link to revoke
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\ConnectedStarRefBots
     */
    public function editConnectedStarRefBot(
        int|string|array|object $peer,
        bool|null $revoked = null,
        string|null $link = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ConnectedStarRefBots
    {
        $_args = ['peer' => $peer];
        if ($revoked !== null) {
            $_args['revoked'] = $revoked;
        }
        if ($link !== null) {
            $_args['link'] = $link;
        }

        return Hydrator::object($this->mp->payments->editConnectedStarRefBot(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ConnectedStarRefBots::class);
    }

    /**
     * Obtain a preview of the possible attributes (chosen randomly) a [gift
     *     »](https://core.telegram.org/api/gifts) can receive after upgrading it to a [collectible
     *     gift »](https://core.telegram.org/api/gifts#collectible-gifts), see [here
     *     »](https://core.telegram.org/api/gifts#collectible-gifts) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarGiftUpgradePreview.html
     *
     * @param int|null $gift_id The gift to upgrade.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftUpgradePreview
     */
    public function getStarGiftUpgradePreview(
        int|null $gift_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftUpgradePreview
    {
        $_args = [];
        if ($gift_id !== null) {
            $_args['gift_id'] = $gift_id;
        }

        return Hydrator::object($this->mp->payments->getStarGiftUpgradePreview(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftUpgradePreview::class);
    }

    /**
     * Upgrade a [gift](https://core.telegram.org/api/gifts) to a [collectible
     *     gift](https://core.telegram.org/api/gifts#collectible-gifts): can only be used if the upgrade
     *     was already paid by the gift sender; see [here
     *     »](https://core.telegram.org/api/gifts#upgrade-a-gift-to-a-collectible-gift) for more info
     *     on the full flow (including the different flow to use in case the upgrade was not paid by the
     *     gift sender).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.upgradeStarGift.html
     *
     * @param Type\InputSavedStarGift|array $stargift The gift to upgrade
     * @param bool|null $keep_original_details Set this flag to keep the original gift text, sender and
     *     receiver in the upgraded gift as a
     *     [starGiftAttributeOriginalDetails](https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeOriginalDetails.html)
     *     attribute.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function upgradeStarGift(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift|array $stargift,
        bool|null $keep_original_details = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['stargift' => $stargift];
        if ($keep_original_details !== null) {
            $_args['keep_original_details'] = $keep_original_details;
        }

        return Hydrator::object($this->mp->payments->upgradeStarGift(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Transfer a [collectible gift](https://core.telegram.org/api/gifts#collectible-gifts) to
     *     another user or channel: can only be used if transfer is free (i.e.
     *     [messageActionStarGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGiftUnique.html).`transfer_stars`
     *     is not set); see [here
     *     »](https://core.telegram.org/api/gifts#transferring-collectible-gifts) for more info on the
     *     full flow (including the different flow to use in case the transfer isn't free).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.transferStarGift.html
     *
     * @param Type\InputSavedStarGift|array $stargift The gift to transfer.
     * @param Type\InputPeer|int|string|array|object $to_id Destination peer.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function transferStarGift(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift|array $stargift,
        int|string|array|object $to_id,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['stargift' => $stargift, 'to_id' => $to_id];

        return Hydrator::object($this->mp->payments->transferStarGift(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Obtain info about a [collectible gift
     *     »](https://core.telegram.org/api/gifts#collectible-gifts) using a slug obtained from a
     *     [collectible gift link »](https://core.telegram.org/api/links#collectible-gift-link).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getUniqueStarGift.html
     *
     * @param string|null $slug The slug.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\UniqueStarGift
     */
    public function getUniqueStarGift(
        string|null $slug = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\UniqueStarGift
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return Hydrator::object($this->mp->payments->getUniqueStarGift(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\UniqueStarGift::class);
    }

    /**
     * Fetch the full list of [gifts](https://core.telegram.org/api/gifts) owned by a peer.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getSavedStarGifts.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Fetch only gifts owned by the specified peer,
     *     such as: a user, with
     *     peer=[inputPeerUser](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerUser.html);
     *     a channel, with
     *     peer=[inputPeerChannel](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerChannel.html);
     *     a [connected business
     *     user](https://core.telegram.org/api/bots/connected-business-bots)
     *     (when executing the method as a bot, over the
     *     business connection), with
     *     peer=[inputPeerUser](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerUser.html).
     * @param bool|null $exclude_unsaved Exclude gifts not pinned on the profile.
     * @param bool|null $exclude_saved Exclude gifts pinned on the profile.
     * @param bool|null $exclude_unlimited Exclude gifts that do not have the
     *     [starGift](https://docs.madelineproto.xyz/API_docs/constructors/starGift.html).`limited`
     *     flag set.
     * @param bool|null $exclude_unique Exclude [collectible gifts
     *     »](https://core.telegram.org/api/gifts#collectible-gifts).
     * @param bool|null $sort_by_value If set, sorts the gifts by price instead of reception date.
     * @param bool|null $exclude_upgradable Exclude gifts that can be [upgraded to collectible gifts
     *     »](https://core.telegram.org/api/gifts#collectible-gifts).
     * @param bool|null $exclude_unupgradable Exclude gifts that cannot be [upgraded to collectible
     *     gifts
     *     »](https://core.telegram.org/api/gifts#collectible-gifts).
     * @param bool|null $peer_color_available
     * @param bool|null $exclude_hosted
     * @param int|null $collection_id Only returns gifts within the specified [collection
     *     »](https://core.telegram.org/api/gifts#gift-collections).
     * @param string|null $offset [Offset for pagination](https://core.telegram.org/api/offsets).
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\SavedStarGifts
     */
    public function getSavedStarGifts(
        int|string|array|object $peer,
        bool|null $exclude_unsaved = null,
        bool|null $exclude_saved = null,
        bool|null $exclude_unlimited = null,
        bool|null $exclude_unique = null,
        bool|null $sort_by_value = null,
        bool|null $exclude_upgradable = null,
        bool|null $exclude_unupgradable = null,
        bool|null $peer_color_available = null,
        bool|null $exclude_hosted = null,
        int|null $collection_id = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SavedStarGifts
    {
        $_args = ['peer' => $peer];
        if ($exclude_unsaved !== null) {
            $_args['exclude_unsaved'] = $exclude_unsaved;
        }
        if ($exclude_saved !== null) {
            $_args['exclude_saved'] = $exclude_saved;
        }
        if ($exclude_unlimited !== null) {
            $_args['exclude_unlimited'] = $exclude_unlimited;
        }
        if ($exclude_unique !== null) {
            $_args['exclude_unique'] = $exclude_unique;
        }
        if ($sort_by_value !== null) {
            $_args['sort_by_value'] = $sort_by_value;
        }
        if ($exclude_upgradable !== null) {
            $_args['exclude_upgradable'] = $exclude_upgradable;
        }
        if ($exclude_unupgradable !== null) {
            $_args['exclude_unupgradable'] = $exclude_unupgradable;
        }
        if ($peer_color_available !== null) {
            $_args['peer_color_available'] = $peer_color_available;
        }
        if ($exclude_hosted !== null) {
            $_args['exclude_hosted'] = $exclude_hosted;
        }
        if ($collection_id !== null) {
            $_args['collection_id'] = $collection_id;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->payments->getSavedStarGifts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SavedStarGifts::class);
    }

    /**
     * Fetch info about specific [gifts](https://core.telegram.org/api/gifts) owned by a peer we
     *     control.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getSavedStarGift.html
     *
     * @param list<Type\InputSavedStarGift>|null $stargift List of gifts to fetch info about.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\SavedStarGifts
     */
    public function getSavedStarGift(
        array|null $stargift = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SavedStarGifts
    {
        $_args = [];
        if ($stargift !== null) {
            $_args['stargift'] = $stargift;
        }

        return Hydrator::object($this->mp->payments->getSavedStarGift(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SavedStarGifts::class);
    }

    /**
     * Convert a [collectible gift »](https://core.telegram.org/api/gifts) to an NFT on the TON
     *     blockchain.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarGiftWithdrawalUrl.html
     *
     * @param Type\InputSavedStarGift|array $stargift The collectible gift to export.
     * @param string|null $tmp_password
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftWithdrawalUrl
     */
    public function getStarGiftWithdrawalUrl(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift|array $stargift,
        string|null $tmp_password = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftWithdrawalUrl
    {
        $_args = ['stargift' => $stargift];
        if ($tmp_password !== null) {
            $_args['tmp_password'] = $tmp_password;
        }

        return Hydrator::object($this->mp->payments->getStarGiftWithdrawalUrl(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftWithdrawalUrl::class);
    }

    /**
     * Enables or disables the reception of notifications every time a [gift
     *     »](https://core.telegram.org/api/gifts) is received by the specified channel, can only be
     *     invoked by admins with `post_messages` [admin
     *     rights](https://docs.madelineproto.xyz/API_docs/constructors/chatAdminRights.html).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.toggleChatStarGiftNotifications.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The channel for which to receive or not
     *     receive notifications.
     * @param bool|null $enabled Whether to enable or disable reception of notifications in the form of
     *     [messageActionStarGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGiftUnique.html)
     *     and
     *     [messageActionStarGift](https://docs.madelineproto.xyz/API_docs/constructors/messageActionStarGift.html)
     *     service messages from the channel.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleChatStarGiftNotifications(
        int|string|array|object $peer,
        bool|null $enabled = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($enabled !== null) {
            $_args['enabled'] = $enabled;
        }

        return (bool) $this->mp->payments->toggleChatStarGiftNotifications(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Pins a received gift on top of the profile of the user or owned channels by using
     *     [payments.toggleStarGiftsPinnedToTop](https://docs.madelineproto.xyz/API_docs/methods/payments.toggleStarGiftsPinnedToTop.html).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.toggleStarGiftsPinnedToTop.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer where to pin the gift.
     * @param list<Type\InputSavedStarGift>|null $stargift The gift to pin.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function toggleStarGiftsPinnedToTop(
        int|string|array|object $peer,
        array|null $stargift = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($stargift !== null) {
            $_args['stargift'] = $stargift;
        }

        return (bool) $this->mp->payments->toggleStarGiftsPinnedToTop(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Checks whether a purchase is possible. Must be called before in-store purchase, official apps
     *     only.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.canPurchaseStore.html
     *
     * @param Type\InputStorePaymentPurpose|array $purpose Payment purpose.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function canPurchaseStore(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose|array $purpose,
        array $_extra = [],
    ): bool
    {
        $_args = ['purpose' => $purpose];

        return (bool) $this->mp->payments->canPurchaseStore(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Get [collectible gifts](https://core.telegram.org/api/gifts#collectible-gifts) of a specific
     *     type currently on resale, see [here
     *     »](https://core.telegram.org/api/gifts#reselling-collectible-gifts) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getResaleStarGifts.html
     *
     * @param bool|null $sort_by_price Sort gifts by price (ascending).
     * @param bool|null $sort_by_num Sort gifts by number (ascending).
     * @param bool|null $for_craft
     * @param bool|null $stars_only
     * @param bool|null $ton_only
     * @param bool|null $fragment_only
     * @param int|null $attributes_hash If a previous call to the method was made and
     *     [payments.resaleStarGifts](https://docs.madelineproto.xyz/API_docs/constructors/payments.resaleStarGifts.html).`attributes_hash`
     *     was set, pass it here to avoid returning any results if they
     *     haven't changed. Otherwise, set this flag and pass `0` to return
     *     [payments.resaleStarGifts](https://docs.madelineproto.xyz/API_docs/constructors/payments.resaleStarGifts.html).`attributes_hash`
     *     and
     *     [payments.resaleStarGifts](https://docs.madelineproto.xyz/API_docs/constructors/payments.resaleStarGifts.html).`attributes`,
     *     **these two fields will not be set** if this flag is not set.
     * @param int|null $gift_id Mandatory identifier of the base gift from which the collectible gift
     *     was upgraded.
     * @param list<Type\StarGiftAttributeId>|null $attributes Optionally filter gifts with the specified
     *     attributes. If no attributes of a specific
     *     type are specified, all attributes of that
     *     type are allowed.
     * @param string|null $offset Offset for pagination. If not equal to an empty string,
     *     [payments.resaleStarGifts](https://docs.madelineproto.xyz/API_docs/constructors/payments.resaleStarGifts.html).`counters`
     *     will not be set to avoid returning the counters every time a new page
     *     is fetched.
     * @param int|null $limit Maximum number of results to return, [see
     *     pagination](https://core.telegram.org/api/offsets)
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\ResaleStarGifts
     */
    public function getResaleStarGifts(
        bool|null $sort_by_price = null,
        bool|null $sort_by_num = null,
        bool|null $for_craft = null,
        bool|null $stars_only = null,
        bool|null $ton_only = null,
        bool|null $fragment_only = null,
        int|null $attributes_hash = null,
        int|null $gift_id = null,
        array|null $attributes = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ResaleStarGifts
    {
        $_args = [];
        if ($sort_by_price !== null) {
            $_args['sort_by_price'] = $sort_by_price;
        }
        if ($sort_by_num !== null) {
            $_args['sort_by_num'] = $sort_by_num;
        }
        if ($for_craft !== null) {
            $_args['for_craft'] = $for_craft;
        }
        if ($stars_only !== null) {
            $_args['stars_only'] = $stars_only;
        }
        if ($ton_only !== null) {
            $_args['ton_only'] = $ton_only;
        }
        if ($fragment_only !== null) {
            $_args['fragment_only'] = $fragment_only;
        }
        if ($attributes_hash !== null) {
            $_args['attributes_hash'] = $attributes_hash;
        }
        if ($gift_id !== null) {
            $_args['gift_id'] = $gift_id;
        }
        if ($attributes !== null) {
            $_args['attributes'] = $attributes;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->payments->getResaleStarGifts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ResaleStarGifts::class);
    }

    /**
     * A [collectible gift we own »](https://core.telegram.org/api/gifts#collectible-gifts) can be
     *     put up for sale on the [gift marketplace
     *     »](https://telegram.org/blog/gift-marketplace-and-more) with this method, see [here
     *     »](https://core.telegram.org/api/gifts#reselling-collectible-gifts) for more info.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.updateStarGiftPrice.html
     *
     * @param Type\InputSavedStarGift|array $stargift The gift to resell.
     * @param Type\StarsAmount|array $resell_amount Resale price of the gift.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function updateStarGiftPrice(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift|array $stargift,
        \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount|array $resell_amount,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['stargift' => $stargift, 'resell_amount' => $resell_amount];

        return Hydrator::object($this->mp->payments->updateStarGiftPrice(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * Create a [star gift collection »](https://core.telegram.org/api/gifts#gift-collections).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.createStarGiftCollection.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer where to create the collection.
     * @param string|null $title Title of the collection.
     * @param list<Type\InputSavedStarGift>|null $stargift Gifts added to the collection.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\StarGiftCollection
     */
    public function createStarGiftCollection(
        int|string|array|object $peer,
        string|null $title = null,
        array|null $stargift = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftCollection
    {
        $_args = ['peer' => $peer];
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($stargift !== null) {
            $_args['stargift'] = $stargift;
        }

        return Hydrator::object($this->mp->payments->createStarGiftCollection(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftCollection::class);
    }

    /**
     * Add or remove gifts from a [star gift collection
     *     »](https://core.telegram.org/api/gifts#gift-collections), or rename the collection.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.updateStarGiftCollection.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer that owns the collection.
     * @param int|null $collection_id Collection ID.
     * @param string|null $title Title of the collection, to rename the collection.
     * @param list<Type\InputSavedStarGift>|null $delete_stargift Can contain a list of gifts to remove
     *     from the collection.
     * @param list<Type\InputSavedStarGift>|null $add_stargift Can contain a list of gifts to add to the
     *     collection.
     * @param list<Type\InputSavedStarGift>|null $order Can contain the new gift order.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\StarGiftCollection
     */
    public function updateStarGiftCollection(
        int|string|array|object $peer,
        int|null $collection_id = null,
        string|null $title = null,
        array|null $delete_stargift = null,
        array|null $add_stargift = null,
        array|null $order = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftCollection
    {
        $_args = ['peer' => $peer];
        if ($collection_id !== null) {
            $_args['collection_id'] = $collection_id;
        }
        if ($title !== null) {
            $_args['title'] = $title;
        }
        if ($delete_stargift !== null) {
            $_args['delete_stargift'] = $delete_stargift;
        }
        if ($add_stargift !== null) {
            $_args['add_stargift'] = $add_stargift;
        }
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return Hydrator::object($this->mp->payments->updateStarGiftCollection(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftCollection::class);
    }

    /**
     * Reorder the [star gift collections »](https://core.telegram.org/api/gifts#gift-collections)
     *     on an owned peer's profile.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.reorderStarGiftCollections.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The owned peer.
     * @param list<int>|null $order New collection order.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function reorderStarGiftCollections(
        int|string|array|object $peer,
        array|null $order = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($order !== null) {
            $_args['order'] = $order;
        }

        return (bool) $this->mp->payments->reorderStarGiftCollections(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Delete a [star gift collection »](https://core.telegram.org/api/gifts#gift-collections).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.deleteStarGiftCollection.html
     *
     * @param Type\InputPeer|int|string|array|object $peer Peer that owns the collection.
     * @param int|null $collection_id ID of the collection.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteStarGiftCollection(
        int|string|array|object $peer,
        int|null $collection_id = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($collection_id !== null) {
            $_args['collection_id'] = $collection_id;
        }

        return (bool) $this->mp->payments->deleteStarGiftCollection(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * Fetches all [star gift collections »](https://core.telegram.org/api/gifts#gift-collections)
     *     of a peer.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarGiftCollections.html
     *
     * @param Type\InputPeer|int|string|array|object $peer The peer.
     * @param int|null $hash string](https://docs.madelineproto.xyz/API_docs/types/long\|string.html) |
     *     Hash ([generated as specified here
     *     »](https://core.telegram.org/api/offsets#hash-generation)) using the
     *     [starGiftCollection](https://docs.madelineproto.xyz/API_docs/constructors/starGiftCollection.html).`hash`
     *     field (**not** the `collection_id` field) of all collections returned by a
     *     previous method call, to avoid refetching the result if it hasn't changed.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftCollections
     */
    public function getStarGiftCollections(
        int|string|array|object $peer,
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftCollections
    {
        $_args = ['peer' => $peer];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->payments->getStarGiftCollections(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftCollections::class);
    }

    /**
     * Get information about the value of a [collectible gift
     *     »](https://core.telegram.org/api/gifts#collectible-gifts).
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getUniqueStarGiftValueInfo.html
     *
     * @param string|null $slug `slug` from a
     *     [starGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/starGiftUnique.html).
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\UniqueStarGiftValueInfo
     */
    public function getUniqueStarGiftValueInfo(
        string|null $slug = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\UniqueStarGiftValueInfo
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return Hydrator::object($this->mp->payments->getUniqueStarGiftValueInfo(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\UniqueStarGiftValueInfo::class);
    }

    /**
     * Check if the specified [gift »](https://core.telegram.org/api/gifts) can be sent.
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.checkCanSendGift.html
     *
     * @param int|null $gift_id Gift ID.
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\CheckCanSendGiftResult
     */
    public function checkCanSendGift(
        int|null $gift_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\CheckCanSendGiftResult
    {
        $_args = [];
        if ($gift_id !== null) {
            $_args['gift_id'] = $gift_id;
        }

        return Hydrator::object($this->mp->payments->checkCanSendGift(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\CheckCanSendGiftResult::class);
    }

    /**
     * payments.getStarGiftAuctionState parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarGiftAuctionState.html
     *
     * @param Type\InputStarGiftAuction|array $auction
     * @param int|null $version
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftAuctionState
     */
    public function getStarGiftAuctionState(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputStarGiftAuction|array $auction,
        int|null $version = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftAuctionState
    {
        $_args = ['auction' => $auction];
        if ($version !== null) {
            $_args['version'] = $version;
        }

        return Hydrator::object($this->mp->payments->getStarGiftAuctionState(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftAuctionState::class);
    }

    /**
     * payments.getStarGiftAuctionAcquiredGifts parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarGiftAuctionAcquiredGifts.html
     *
     * @param int|null $gift_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftAuctionAcquiredGifts
     */
    public function getStarGiftAuctionAcquiredGifts(
        int|null $gift_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftAuctionAcquiredGifts
    {
        $_args = [];
        if ($gift_id !== null) {
            $_args['gift_id'] = $gift_id;
        }

        return Hydrator::object($this->mp->payments->getStarGiftAuctionAcquiredGifts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftAuctionAcquiredGifts::class);
    }

    /**
     * payments.getStarGiftActiveAuctions parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarGiftActiveAuctions.html
     *
     * @param int|null $hash string.html) | Optional
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftActiveAuctions
     */
    public function getStarGiftActiveAuctions(
        int|null $hash = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftActiveAuctions
    {
        $_args = [];
        if ($hash !== null) {
            $_args['hash'] = $hash;
        }

        return Hydrator::object($this->mp->payments->getStarGiftActiveAuctions(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftActiveAuctions::class);
    }

    /**
     * payments.resolveStarGiftOffer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.resolveStarGiftOffer.html
     *
     * @param bool|null $decline
     * @param int|null $offer_msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function resolveStarGiftOffer(
        bool|null $decline = null,
        int|null $offer_msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($decline !== null) {
            $_args['decline'] = $decline;
        }
        if ($offer_msg_id !== null) {
            $_args['offer_msg_id'] = $offer_msg_id;
        }

        return Hydrator::object($this->mp->payments->resolveStarGiftOffer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * payments.sendStarGiftOffer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.sendStarGiftOffer.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param Type\StarsAmount|array $price
     * @param string|null $slug
     * @param int|null $duration
     * @param int|null $allow_paid_stars
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function sendStarGiftOffer(
        int|string|array|object $peer,
        \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount|array $price,
        string|null $slug = null,
        int|null $duration = null,
        int|null $allow_paid_stars = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = ['peer' => $peer, 'price' => $price];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }
        if ($duration !== null) {
            $_args['duration'] = $duration;
        }
        if ($allow_paid_stars !== null) {
            $_args['allow_paid_stars'] = $allow_paid_stars;
        }

        return Hydrator::object($this->mp->payments->sendStarGiftOffer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * payments.getStarGiftUpgradeAttributes parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getStarGiftUpgradeAttributes.html
     *
     * @param int|null $gift_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftUpgradeAttributes
     */
    public function getStarGiftUpgradeAttributes(
        int|null $gift_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftUpgradeAttributes
    {
        $_args = [];
        if ($gift_id !== null) {
            $_args['gift_id'] = $gift_id;
        }

        return Hydrator::object($this->mp->payments->getStarGiftUpgradeAttributes(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftUpgradeAttributes::class);
    }

    /**
     * payments.getCraftStarGifts parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getCraftStarGifts.html
     *
     * @param int|null $gift_id
     * @param string|null $offset
     * @param int|null $limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\SavedStarGifts
     */
    public function getCraftStarGifts(
        int|null $gift_id = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SavedStarGifts
    {
        $_args = [];
        if ($gift_id !== null) {
            $_args['gift_id'] = $gift_id;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->payments->getCraftStarGifts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\SavedStarGifts::class);
    }

    /**
     * payments.craftStarGift parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.craftStarGift.html
     *
     * @param list<Type\InputSavedStarGift>|null $stargift
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function craftStarGift(
        array|null $stargift = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($stargift !== null) {
            $_args['stargift'] = $stargift;
        }

        return Hydrator::object($this->mp->payments->craftStarGift(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * payments.getCurrencyRates parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getCurrencyRates.html
     *
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\CurrencyRates
     */
    public function getCurrencyRates(
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\CurrencyRates
    {
        $_args = [];

        return Hydrator::object($this->mp->payments->getCurrencyRates(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\CurrencyRates::class);
    }

    /**
     * payments.getOnrampProviders parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getOnrampProviders.html
     *
     * @param string|null $crypto_currency
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<Type\OnrampProviderInfo>
     */
    public function getOnrampProviders(
        string|null $crypto_currency = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($crypto_currency !== null) {
            $_args['crypto_currency'] = $crypto_currency;
        }

        return Hydrator::list($this->mp->payments->getOnrampProviders(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\OnrampProviderInfo::class);
    }

    /**
     * payments.getOnrampBaseCurrencies parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getOnrampBaseCurrencies.html
     *
     * @param string|null $provider
     * @param string|null $crypto_currency
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return list<string>
     */
    public function getOnrampBaseCurrencies(
        string|null $provider = null,
        string|null $crypto_currency = null,
        array $_extra = [],
    ): array
    {
        $_args = [];
        if ($provider !== null) {
            $_args['provider'] = $provider;
        }
        if ($crypto_currency !== null) {
            $_args['crypto_currency'] = $crypto_currency;
        }

        return (array) Hydrator::deep($this->mp->payments->getOnrampBaseCurrencies(...Hydrator::toWire($_args + $_extra)));
    }

    /**
     * payments.getOnrampAvailability parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getOnrampAvailability.html
     *
     * @param string|null $provider
     * @param string|null $crypto_currency
     * @param string|null $base_currency
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\OnrampAvailability
     */
    public function getOnrampAvailability(
        string|null $provider = null,
        string|null $crypto_currency = null,
        string|null $base_currency = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\OnrampAvailability
    {
        $_args = [];
        if ($provider !== null) {
            $_args['provider'] = $provider;
        }
        if ($crypto_currency !== null) {
            $_args['crypto_currency'] = $crypto_currency;
        }
        if ($base_currency !== null) {
            $_args['base_currency'] = $base_currency;
        }

        return Hydrator::object($this->mp->payments->getOnrampAvailability(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\OnrampAvailability::class);
    }

    /**
     * payments.getOnrampLimits parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getOnrampLimits.html
     *
     * @param string|null $provider
     * @param string|null $crypto_currency
     * @param string|null $base_currency
     * @param string|null $payment_method
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\OnrampLimits
     */
    public function getOnrampLimits(
        string|null $provider = null,
        string|null $crypto_currency = null,
        string|null $base_currency = null,
        string|null $payment_method = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\OnrampLimits
    {
        $_args = [];
        if ($provider !== null) {
            $_args['provider'] = $provider;
        }
        if ($crypto_currency !== null) {
            $_args['crypto_currency'] = $crypto_currency;
        }
        if ($base_currency !== null) {
            $_args['base_currency'] = $base_currency;
        }
        if ($payment_method !== null) {
            $_args['payment_method'] = $payment_method;
        }

        return Hydrator::object($this->mp->payments->getOnrampLimits(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\OnrampLimits::class);
    }

    /**
     * payments.getOnrampQuote parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getOnrampQuote.html
     *
     * @param string|null $provider
     * @param string|null $crypto_currency
     * @param string|null $base_currency
     * @param string|null $base_amount
     * @param string|null $crypto_amount
     * @param string|null $payment_method
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\OnrampQuote
     */
    public function getOnrampQuote(
        string|null $provider = null,
        string|null $crypto_currency = null,
        string|null $base_currency = null,
        string|null $base_amount = null,
        string|null $crypto_amount = null,
        string|null $payment_method = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\OnrampQuote
    {
        $_args = [];
        if ($provider !== null) {
            $_args['provider'] = $provider;
        }
        if ($crypto_currency !== null) {
            $_args['crypto_currency'] = $crypto_currency;
        }
        if ($base_currency !== null) {
            $_args['base_currency'] = $base_currency;
        }
        if ($base_amount !== null) {
            $_args['base_amount'] = $base_amount;
        }
        if ($crypto_amount !== null) {
            $_args['crypto_amount'] = $crypto_amount;
        }
        if ($payment_method !== null) {
            $_args['payment_method'] = $payment_method;
        }

        return Hydrator::object($this->mp->payments->getOnrampQuote(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\OnrampQuote::class);
    }

    /**
     * payments.createOnrampSession parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.createOnrampSession.html
     *
     * @param string|null $provider
     * @param string|null $crypto_currency
     * @param string|null $address
     * @param string|null $payment_method
     * @param string|null $base_currency
     * @param string|null $base_amount
     * @param string|null $memo
     * @param string|null $theme
     * @param string|null $success_return_url
     * @param string|null $fail_return_url
     * @param string|null $crypto_amount
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\OnrampSession
     */
    public function createOnrampSession(
        string|null $provider = null,
        string|null $crypto_currency = null,
        string|null $address = null,
        string|null $payment_method = null,
        string|null $base_currency = null,
        string|null $base_amount = null,
        string|null $memo = null,
        string|null $theme = null,
        string|null $success_return_url = null,
        string|null $fail_return_url = null,
        string|null $crypto_amount = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\OnrampSession
    {
        $_args = [];
        if ($provider !== null) {
            $_args['provider'] = $provider;
        }
        if ($crypto_currency !== null) {
            $_args['crypto_currency'] = $crypto_currency;
        }
        if ($address !== null) {
            $_args['address'] = $address;
        }
        if ($payment_method !== null) {
            $_args['payment_method'] = $payment_method;
        }
        if ($base_currency !== null) {
            $_args['base_currency'] = $base_currency;
        }
        if ($base_amount !== null) {
            $_args['base_amount'] = $base_amount;
        }
        if ($memo !== null) {
            $_args['memo'] = $memo;
        }
        if ($theme !== null) {
            $_args['theme'] = $theme;
        }
        if ($success_return_url !== null) {
            $_args['success_return_url'] = $success_return_url;
        }
        if ($fail_return_url !== null) {
            $_args['fail_return_url'] = $fail_return_url;
        }
        if ($crypto_amount !== null) {
            $_args['crypto_amount'] = $crypto_amount;
        }

        return Hydrator::object($this->mp->payments->createOnrampSession(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\OnrampSession::class);
    }

    /**
     * payments.withdrawStarGift parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.withdrawStarGift.html
     *
     * @param Type\InputSavedStarGift|array $stargift
     * @param bool|null $keep_on_profile
     * @param string|null $tmp_password
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function withdrawStarGift(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift|array $stargift,
        bool|null $keep_on_profile = null,
        string|null $tmp_password = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['stargift' => $stargift];
        if ($keep_on_profile !== null) {
            $_args['keep_on_profile'] = $keep_on_profile;
        }
        if ($tmp_password !== null) {
            $_args['tmp_password'] = $tmp_password;
        }

        return (bool) $this->mp->payments->withdrawStarGift(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * payments.depositStarGift parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.depositStarGift.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param bool|null $hide_sender
     * @param string|null $slug
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftDepositPayload
     */
    public function depositStarGift(
        int|string|array|object $peer,
        bool|null $hide_sender = null,
        string|null $slug = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftDepositPayload
    {
        $_args = ['peer' => $peer];
        if ($hide_sender !== null) {
            $_args['hide_sender'] = $hide_sender;
        }
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return Hydrator::object($this->mp->payments->depositStarGift(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftDepositPayload::class);
    }

    /**
     * payments.displayStarGift parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.displayStarGift.html
     *
     * @param Type\InputPeer|int|string|array|object|null $peer
     * @param string|null $slug
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function displayStarGift(
        int|string|array|object|null $peer = null,
        string|null $slug = null,
        array $_extra = [],
    ): bool
    {
        $_args = [];
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return (bool) $this->mp->payments->displayStarGift(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * payments.deleteStarGift parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.deleteStarGift.html
     *
     * @param Type\InputSavedStarGift|array $stargift
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function deleteStarGift(
        \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift|array $stargift,
        array $_extra = [],
    ): bool
    {
        $_args = ['stargift' => $stargift];

        return (bool) $this->mp->payments->deleteStarGift(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * payments.withdrawStarsRevenueToWallet parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.withdrawStarsRevenueToWallet.html
     *
     * @param Type\InputPeer|int|string|array|object $peer
     * @param bool|null $ton
     * @param int|null $amount
     * @param string|null $tmp_password
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return bool
     */
    public function withdrawStarsRevenueToWallet(
        int|string|array|object $peer,
        bool|null $ton = null,
        int|null $amount = null,
        string|null $tmp_password = null,
        array $_extra = [],
    ): bool
    {
        $_args = ['peer' => $peer];
        if ($ton !== null) {
            $_args['ton'] = $ton;
        }
        if ($amount !== null) {
            $_args['amount'] = $amount;
        }
        if ($tmp_password !== null) {
            $_args['tmp_password'] = $tmp_password;
        }

        return (bool) $this->mp->payments->withdrawStarsRevenueToWallet(...Hydrator::toWire($_args + $_extra));
    }

    /**
     * payments.buyStarGiftOnchain parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.buyStarGiftOnchain.html
     *
     * @param bool|null $show_name
     * @param string|null $slug
     * @param int|null $expected_amount
     * @param Type\InputPeer|int|string|array|object|null $peer
     * @param Type\TextWithEntities|array|null $message
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftOnchainSalePayload
     */
    public function buyStarGiftOnchain(
        bool|null $show_name = null,
        string|null $slug = null,
        int|null $expected_amount = null,
        int|string|array|object|null $peer = null,
        \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities|array|null $message = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainSalePayload
    {
        $_args = [];
        if ($show_name !== null) {
            $_args['show_name'] = $show_name;
        }
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }
        if ($expected_amount !== null) {
            $_args['expected_amount'] = $expected_amount;
        }
        if ($peer !== null) {
            $_args['peer'] = $peer;
        }
        if ($message !== null) {
            $_args['message'] = $message;
        }

        return Hydrator::object($this->mp->payments->buyStarGiftOnchain(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainSalePayload::class);
    }

    /**
     * payments.updateStarGiftOnchainPrice parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.updateStarGiftOnchainPrice.html
     *
     * @param string|null $slug
     * @param int|null $amount
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftOnchainSalePayload
     */
    public function updateStarGiftOnchainPrice(
        string|null $slug = null,
        int|null $amount = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainSalePayload
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }
        if ($amount !== null) {
            $_args['amount'] = $amount;
        }

        return Hydrator::object($this->mp->payments->updateStarGiftOnchainPrice(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainSalePayload::class);
    }

    /**
     * payments.cancelStarGiftOnchainSale parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.cancelStarGiftOnchainSale.html
     *
     * @param string|null $slug
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftOnchainSalePayload
     */
    public function cancelStarGiftOnchainSale(
        string|null $slug = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainSalePayload
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }

        return Hydrator::object($this->mp->payments->cancelStarGiftOnchainSale(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainSalePayload::class);
    }

    /**
     * payments.sendStarGiftOnchainOffer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.sendStarGiftOnchainOffer.html
     *
     * @param string|null $slug
     * @param int|null $amount
     * @param int|null $duration
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftOnchainOfferTx
     */
    public function sendStarGiftOnchainOffer(
        string|null $slug = null,
        int|null $amount = null,
        int|null $duration = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTx
    {
        $_args = [];
        if ($slug !== null) {
            $_args['slug'] = $slug;
        }
        if ($amount !== null) {
            $_args['amount'] = $amount;
        }
        if ($duration !== null) {
            $_args['duration'] = $duration;
        }

        return Hydrator::object($this->mp->payments->sendStarGiftOnchainOffer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTx::class);
    }

    /**
     * payments.acceptStarGiftOnchainOffer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.acceptStarGiftOnchainOffer.html
     *
     * @param int|null $offer_msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftOnchainOfferTx
     */
    public function acceptStarGiftOnchainOffer(
        int|null $offer_msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTx
    {
        $_args = [];
        if ($offer_msg_id !== null) {
            $_args['offer_msg_id'] = $offer_msg_id;
        }

        return Hydrator::object($this->mp->payments->acceptStarGiftOnchainOffer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTx::class);
    }

    /**
     * payments.declineStarGiftOnchainOffer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.declineStarGiftOnchainOffer.html
     *
     * @param int|null $offer_msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Updates
     */
    public function declineStarGiftOnchainOffer(
        int|null $offer_msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Updates
    {
        $_args = [];
        if ($offer_msg_id !== null) {
            $_args['offer_msg_id'] = $offer_msg_id;
        }

        return Hydrator::object($this->mp->payments->declineStarGiftOnchainOffer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Updates::class);
    }

    /**
     * payments.cancelStarGiftOnchainOffer parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.cancelStarGiftOnchainOffer.html
     *
     * @param int|null $offer_msg_id
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\StarGiftOnchainOfferTx
     */
    public function cancelStarGiftOnchainOffer(
        int|null $offer_msg_id = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTx
    {
        $_args = [];
        if ($offer_msg_id !== null) {
            $_args['offer_msg_id'] = $offer_msg_id;
        }

        return Hydrator::object($this->mp->payments->cancelStarGiftOnchainOffer(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainOfferTx::class);
    }

    /**
     * payments.getResaleStarGiftsMerged parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getResaleStarGiftsMerged.html
     *
     * @param bool|null $sort_by_price
     * @param bool|null $sort_by_num
     * @param bool|null $sort_desc
     * @param bool|null $stars_only
     * @param bool|null $ton_only
     * @param int|null $attributes_hash
     * @param list<int>|null $gift_ids
     * @param list<Type\StarGiftAttributeId>|null $attributes
     * @param string|null $query
     * @param string|null $offset
     * @param int|null $limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\ResaleStarGifts
     */
    public function getResaleStarGiftsMerged(
        bool|null $sort_by_price = null,
        bool|null $sort_by_num = null,
        bool|null $sort_desc = null,
        bool|null $stars_only = null,
        bool|null $ton_only = null,
        int|null $attributes_hash = null,
        array|null $gift_ids = null,
        array|null $attributes = null,
        string|null $query = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ResaleStarGifts
    {
        $_args = [];
        if ($sort_by_price !== null) {
            $_args['sort_by_price'] = $sort_by_price;
        }
        if ($sort_by_num !== null) {
            $_args['sort_by_num'] = $sort_by_num;
        }
        if ($sort_desc !== null) {
            $_args['sort_desc'] = $sort_desc;
        }
        if ($stars_only !== null) {
            $_args['stars_only'] = $stars_only;
        }
        if ($ton_only !== null) {
            $_args['ton_only'] = $ton_only;
        }
        if ($attributes_hash !== null) {
            $_args['attributes_hash'] = $attributes_hash;
        }
        if ($gift_ids !== null) {
            $_args['gift_ids'] = $gift_ids;
        }
        if ($attributes !== null) {
            $_args['attributes'] = $attributes;
        }
        if ($query !== null) {
            $_args['query'] = $query;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->payments->getResaleStarGiftsMerged(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\ResaleStarGifts::class);
    }

    /**
     * payments.getUnlistedStarGifts parameters, return type and example
     *
     * @see https://docs.madelineproto.xyz/API_docs/methods/payments.getUnlistedStarGifts.html
     *
     * @param bool|null $offerable
     * @param list<int>|null $gift_ids
     * @param list<Type\StarGiftAttributeId>|null $attributes
     * @param int|null $gift_num
     * @param string|null $offset
     * @param int|null $limit
     * @param array<string, mixed> $_extra Opzioni native di MadelineProto (floodWaitLimit, queueId, cancellation, ...)
     * @return Type\Payments\UnlistedStarGifts
     */
    public function getUnlistedStarGifts(
        bool|null $offerable = null,
        array|null $gift_ids = null,
        array|null $attributes = null,
        int|null $gift_num = null,
        string|null $offset = null,
        int|null $limit = null,
        array $_extra = [],
    ): \Bazzastyle\BazzaUserBot\Tl\Type\Payments\UnlistedStarGifts
    {
        $_args = [];
        if ($offerable !== null) {
            $_args['offerable'] = $offerable;
        }
        if ($gift_ids !== null) {
            $_args['gift_ids'] = $gift_ids;
        }
        if ($attributes !== null) {
            $_args['attributes'] = $attributes;
        }
        if ($gift_num !== null) {
            $_args['gift_num'] = $gift_num;
        }
        if ($offset !== null) {
            $_args['offset'] = $offset;
        }
        if ($limit !== null) {
            $_args['limit'] = $limit;
        }

        return Hydrator::object($this->mp->payments->getUnlistedStarGifts(...Hydrator::toWire($_args + $_extra)), \Bazzastyle\BazzaUserBot\Tl\Type\Payments\UnlistedStarGifts::class);
    }
}
