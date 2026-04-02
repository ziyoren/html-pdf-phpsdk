<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Types;

class Task
{
    public function __construct(
        public string $id,
        public TaskStatus $status,
        public string $type,
        public array $params,
        public ?array $result,
        public ?string $error,
        public string $createdAt,
        public string $updatedAt,
        public ?string $completedAt
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            status: TaskStatus::fromString($data['status']),
            type: $data['type'],
            params: $data['params'],
            result: $data['result'] ?? null,
            error: $data['error'] ?? null,
            createdAt: $data['createdAt'],
            updatedAt: $data['updatedAt'],
            completedAt: $data['completedAt'] ?? null
        );
    }
}
