<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Types;

class SyncResult
{
    public function __construct(
        public string $pdfUrl,
        public string $fileName,
        public int $fileSize
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            pdfUrl: $data['pdfUrl'],
            fileName: $data['fileName'],
            fileSize: $data['fileSize']
        );
    }
}
