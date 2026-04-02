<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Utils;

class WebhookValidator
{
    public static function validate(string $body, string $signature, string $secret): bool
    {
        $expectedSignature = hash_hmac('sha256', $body, $secret);
        return hash_equals($expectedSignature, $signature);
    }
}
