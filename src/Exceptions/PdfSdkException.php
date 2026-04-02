<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Exceptions;

use Exception;

class PdfSdkException extends Exception
{
    protected ?array $responseBody = null;

    public function __construct(
        string $message = '',
        int $code = 0,
        ?Exception $previous = null,
        ?array $responseBody = null
    ) {
        parent::__construct($message, $code, $previous);
        $this->responseBody = $responseBody;
    }

    public function getResponseBody(): ?array
    {
        return $this->responseBody;
    }
}
