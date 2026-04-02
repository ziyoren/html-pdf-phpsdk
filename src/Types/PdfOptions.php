<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Types;

class PdfOptions
{
    public function __construct(
        public ?string $fileName = null,
        public ?string $format = 'A4',
        public ?Margin $margin = null,
        public ?bool $printBackground = true,
        public ?bool $landscape = false,
        public ?float $scale = 1.0,
        public ?bool $uploadToOss = true,
        public ?string $ossKeyPrefix = null,
        public ?string $webhookUrl = null
    ) {}

    public static function fromArray(array $data): self
    {
        $options = new self();
        $options->fileName = $data['fileName'] ?? null;
        $options->format = $data['format'] ?? 'A4';
        $options->margin = isset($data['margin']) ? Margin::fromArray($data['margin']) : null;
        $options->printBackground = $data['printBackground'] ?? true;
        $options->landscape = $data['landscape'] ?? false;
        $options->scale = $data['scale'] ?? 1.0;
        $options->uploadToOss = $data['uploadToOss'] ?? true;
        $options->ossKeyPrefix = $data['ossKeyPrefix'] ?? null;
        $options->webhookUrl = $data['webhookUrl'] ?? null;
        return $options;
    }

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
