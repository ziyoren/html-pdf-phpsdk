<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Resources;

use Ziyoren\HtmlPdf\Types\Task;
use Ziyoren\HtmlPdf\Types\TaskList;
use Ziyoren\HtmlPdf\Types\TaskStatus;

class TaskResource extends AbstractResource
{
    public function get(string $taskId): Task
    {
        $response = $this->get("/api/pdf/task/{$taskId}");
        return Task::fromArray($response);
    }

    public function list(?TaskStatus $status = null, int $limit = 10, int $offset = 0): TaskList
    {
        $query = ['limit' => $limit, 'offset' => $offset];
        if ($status !== null) {
            $query['status'] = $status->value;
        }
        $response = $this->get('/api/pdf/tasks', $query);
        return TaskList::fromArray($response);
    }
}
