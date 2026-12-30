<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Entry point dei metodi tipizzati. Uso: $tl = new Api($context->api); $tl->messages->getHistory(peer: ...).
 */
final class Api
{
    public readonly Api\Account $account;
    public readonly Api\Agent $agent;
    public readonly Api\Aicompose $aicompose;
    public readonly Api\Auth $auth;
    public readonly Api\Bots $bots;
    public readonly Api\Channels $channels;
    public readonly Api\Chatlists $chatlists;
    public readonly Api\Communities $communities;
    public readonly Api\Contacts $contacts;
    public readonly Api\Ephemeral $ephemeral;
    public readonly Api\Feed $feed;
    public readonly Api\Folders $folders;
    public readonly Api\Fragment $fragment;
    public readonly Api\Help $help;
    public readonly Api\Langpack $langpack;
    public readonly Api\Messages $messages;
    public readonly Api\Payments $payments;
    public readonly Api\Phone $phone;
    public readonly Api\Photos $photos;
    public readonly Api\Premium $premium;
    public readonly Api\Smsjobs $smsjobs;
    public readonly Api\Stats $stats;
    public readonly Api\Stickers $stickers;
    public readonly Api\Stories $stories;
    public readonly Api\Toncenter $toncenter;
    public readonly Api\Updates $updates;
    public readonly Api\Upload $upload;
    public readonly Api\Users $users;
    public readonly Api\Wallet $wallet;

    /** @param object $mp istanza MadelineProto (API o EventHandler) */
    public function __construct(object $mp)
    {
        $this->account = new Api\Account($mp);
        $this->agent = new Api\Agent($mp);
        $this->aicompose = new Api\Aicompose($mp);
        $this->auth = new Api\Auth($mp);
        $this->bots = new Api\Bots($mp);
        $this->channels = new Api\Channels($mp);
        $this->chatlists = new Api\Chatlists($mp);
        $this->communities = new Api\Communities($mp);
        $this->contacts = new Api\Contacts($mp);
        $this->ephemeral = new Api\Ephemeral($mp);
        $this->feed = new Api\Feed($mp);
        $this->folders = new Api\Folders($mp);
        $this->fragment = new Api\Fragment($mp);
        $this->help = new Api\Help($mp);
        $this->langpack = new Api\Langpack($mp);
        $this->messages = new Api\Messages($mp);
        $this->payments = new Api\Payments($mp);
        $this->phone = new Api\Phone($mp);
        $this->photos = new Api\Photos($mp);
        $this->premium = new Api\Premium($mp);
        $this->smsjobs = new Api\Smsjobs($mp);
        $this->stats = new Api\Stats($mp);
        $this->stickers = new Api\Stickers($mp);
        $this->stories = new Api\Stories($mp);
        $this->toncenter = new Api\Toncenter($mp);
        $this->updates = new Api\Updates($mp);
        $this->upload = new Api\Upload($mp);
        $this->users = new Api\Users($mp);
        $this->wallet = new Api\Wallet($mp);
    }
}
