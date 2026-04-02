<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Resources;

use Ziyoren\HtmlPdf\Types\AsyncTask;
use Ziyoren\HtmlPdf\Types\PdfOptions;

class AsyncResource extends AbstractResource
{
    public function createFromUrl(string $url, ?PdfOptions $options = null): AsyncTask
    {
        $data = ['url' => $url];
        if ($options !== null) {
            $data = array_merge($data, $options->toArray());
        }
        $response = $this->post('/api/pdf/url/async', $data);
        return AsyncTask::fromArray($response);
    }

    public function createFromHtml(string $html, ?PdfOptions $options = null): AsyncTask
    {
        $data = ['html' => $html];
        if ($options !== null) {
            $data = array_merge($data, $options->toArray());
        }
        $response = $this->post('/api/pdf/html/async', $data);
        return AsyncTask::fromArray($response);
    }
}
