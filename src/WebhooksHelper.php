<?php

namespace Insion;

use Insion\Core\WebhookSignature;

/**
 * Verify an HMAC webhook signature.
 *
 * Extract the signature from the "X-Signature" header and pass it as the signatureHeader parameter.
 */
class WebhooksHelper
{
    /**
     * @param (
     *    string
     *   |null
     * ) $requestBody
     * @param (
     *    string
     *   |null
     * ) $signatureHeader
     * @param (
     *    string
     *   |null
     * ) $signatureKey
     * @return bool
     */
    public static function verifySignature(string|null $requestBody, string|null $signatureHeader, string|null $signatureKey): bool
    {
        if ($requestBody === null || $requestBody === '' || $signatureHeader === null || $signatureHeader === '' || $signatureKey === null || $signatureKey === '') {
            return false;
        }

        $signature = $signatureHeader;

        $payload = $requestBody;

        $expected = WebhookSignature::computeHmacSignature(
            payload: $payload,
            secret: $signatureKey,
            algorithm: "sha256",
            encoding: "hex",
        );

        return WebhookSignature::timingSafeEqual($signature, $expected);
    }
}
