<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Types;

class Margin
{
    public function __construct(
        public ?string $top = '20px',
        public ?string $right = '20px',
        public ?string $bottom = '20px',
        public ?string $left = '20px'
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            top: $data['top'] ?? '20px',
            right: $data['right'] ?? '20px',
            bottom: $data['bottom'] ?? '20px',
            left: $data['left'] ?? '20px'
        );
    }

    public function toArray(): array
    {
        return [
            'top' => $this->top,
            'right' => $this->right,
            'bottom' => $this->bottom,
            'left' => $this->left,
        ];
    }
}
