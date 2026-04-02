<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Resources;

use Ziyoren\HtmlPdf\Types\PdfOptions;
use Ziyoren\HtmlPdf\Types\SyncResult;

class SyncResource extends AbstractResource
{
    public function convertUrl(string $url, ?PdfOptions $options = null): SyncResult
    {
        $data = ['url' => $url];
        if ($options !== null) {
            $data = array_merge($data, $options->toArray());
        }
        $response = $this->post('/api/pdf/url', $data);
        return SyncResult::fromArray($response);
    }

    public function convertHtml(string $html, ?PdfOptions $options = null): SyncResult
    {
        $data = ['html' => $html];
        if ($options !== null) {
            $data = array_merge($data, $options->toArray());
        }
        $response = $this->post('/api/pdf/html', $data);
        return SyncResult::fromArray($response);
    }
}
