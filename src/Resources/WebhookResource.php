<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Resources;

use JsonException;
use Ziyoren\HtmlPdf\Types\WebhookPayload;
use Ziyoren\HtmlPdf\Utils\WebhookValidator;

class WebhookResource
{
    public function parse(string $body): WebhookPayload
    {
        $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        return WebhookPayload::fromArray($data);
    }

    public function validate(string $body, string $signature, string $secret): bool
    {
        return WebhookValidator::validate($body, $signature, $secret);
    }
}
