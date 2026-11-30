<?php

namespace Insion\Types;

enum WebhookUserPayloadStatus: string
{
    case Suspended = "Suspended";
    case Compliant = "Compliant";
    case Banned = "Banned";
}
