<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Update;

enum UpdateType: string
{
    case Message = 'message';
    case EditedMessage = 'edited_message';
    case ServiceMessage = 'service_message';
    case Other = 'other';
}
