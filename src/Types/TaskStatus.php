<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Types;

enum TaskStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case FAILED = 'failed';

    public static function fromString(string $status): self
    {
        return match($status) {
            'pending' => self::PENDING,
            'processing' => self::PROCESSING,
            'completed' => self::COMPLETED,
            'failed' => self::FAILED,
            default => throw new \InvalidArgumentException("Unknown task status: {$status}"),
        };
    }
}
