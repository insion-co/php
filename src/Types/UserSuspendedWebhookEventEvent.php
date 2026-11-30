<?php

namespace Insion\Types;

enum UserSuspendedWebhookEventEvent: string
{
    case UserSuspended = "user.suspended";
}
