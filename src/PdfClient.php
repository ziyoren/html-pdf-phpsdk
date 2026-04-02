<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf;

use Ziyoren\HtmlPdf\Resources\AsyncResource;
use Ziyoren\HtmlPdf\Resources\SyncResource;
use Ziyoren\HtmlPdf\Resources\TaskResource;
use Ziyoren\HtmlPdf\Resources\WebhookResource;

class PdfClient
{
    private Config $config;
    private ?SyncResource $sync = null;
    private ?AsyncResource $async = null;
    private ?TaskResource $tasks = null;
    private ?WebhookResource $webhook = null;

    public function __construct(
        string $baseUrl,
        string $apiKey,
        array $guzzleOptions = []
    ) {
        $this->config = new Config($baseUrl, $apiKey, $guzzleOptions);
    }

    public function sync(): SyncResource
    {
        if ($this->sync === null) {
            $this->sync = new SyncResource($this->config);
        }
        return $this->sync;
    }

    public function async(): AsyncResource
    {
        if ($this->async === null) {
            $this->async = new AsyncResource($this->config);
        }
        return $this->async;
    }

    public function tasks(): TaskResource
    {
        if ($this->tasks === null) {
            $this->tasks = new TaskResource($this->config);
        }
        return $this->tasks;
    }

    public function webhook(): WebhookResource
    {
        if ($this->webhook === null) {
            $this->webhook = new WebhookResource();
        }
        return $this->webhook;
    }
}
