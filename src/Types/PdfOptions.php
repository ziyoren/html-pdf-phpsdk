<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Types;

class PdfOptions
{
    public ?string $fileName = null;
    public ?string $format = 'A4';
    public ?Margin $margin = null;
    public ?bool $printBackground = true;
    public ?bool $landscape = false;
    public ?float $scale = 1.0;
    public ?bool $uploadToOss = true;
    public ?string $ossKeyPrefix = null;
    public ?string $webhookUrl = null;

    public function toArray(): array
    {
        $data = [
            'fileName' => $this->fileName,
            'format' => $this->format,
            'printBackground' => $this->printBackground,
            'landscape' => $this->landscape,
            'scale' => $this->scale,
            'uploadToOss' => $this->uploadToOss,
            'ossKeyPrefix' => $this->ossKeyPrefix,
            'webhookUrl' => $this->webhookUrl,
        ];

        if ($this->margin !== null) {
            $data['margin'] = $this->margin->toArray();
        }

        return array_filter($data, fn($v) => $v !== null);
    }
}
