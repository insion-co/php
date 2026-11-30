<?php

namespace Insion\Types;

enum WebhookRecordPayloadStatus: string
{
    case Flagged = "Flagged";
    case Compliant = "Compliant";
}
