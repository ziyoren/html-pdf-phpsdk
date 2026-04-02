<?php
declare(strict_types=1);
namespace Ziyoren\HtmlPdf\Exceptions;

class NetworkException extends PdfSdkException
{
    public function __construct(
        string $message = 'Network error',
        ?\Exception $previous = null
    ) {
        parent::__construct($message, 0, $previous, null);
    }
}
