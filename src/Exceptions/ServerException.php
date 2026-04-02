<?php
declare(strict_types=1);
namespace Ziyoren\HtmlPdf\Exceptions;

class ServerException extends PdfSdkException
{
    public function __construct(
        string $message = 'Server error',
        int $code = 500,
        ?array $responseBody = null,
        ?\Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous, $responseBody);
    }
}
