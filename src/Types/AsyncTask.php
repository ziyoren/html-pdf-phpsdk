<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Types;

class AsyncTask
{
    public function __construct(
        public string $taskId,
        public TaskStatus $status,
        public ?string $pdfUrl,
        public string $message,
        public string $checkUrl
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            taskId: $data['taskId'],
            status: TaskStatus::fromString($data['status']),
            pdfUrl: $data['pdfUrl'] ?? null,
            message: $data['message'],
            checkUrl: $data['checkUrl']
        );
    }
}
