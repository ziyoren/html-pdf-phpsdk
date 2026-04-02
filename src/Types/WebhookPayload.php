<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Types;

class WebhookPayload
{
    public function __construct(
        public string $taskId,
        public TaskStatus $status,
        public string $completedAt
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            taskId: $data['taskId'],
            status: TaskStatus::fromString($data['status']),
            completedAt: $data['completedAt']
        );
    }
}
