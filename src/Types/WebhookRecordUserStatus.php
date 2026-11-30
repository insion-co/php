<?php

namespace Insion\Types;

enum WebhookRecordUserStatus: string
{
    case Suspended = "Suspended";
    case Compliant = "Compliant";
    case Banned = "Banned";
}
