<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Types;

class TaskList
{
    public function __construct(
        public array $tasks,
        public int $total,
        public int $limit,
        public int $offset
    ) {}

    public static function fromArray(array $data): self
    {
        $tasks = array_map(
            fn($task) => Task::fromArray($task),
            $data['tasks'] ?? $data['data'] ?? []
        );

        return new self(
            tasks: $tasks,
            total: $data['total'] ?? count($tasks),
            limit: $data['limit'] ?? 10,
            offset: $data['offset'] ?? 0
        );
    }
}
