# HtmlPdf

PHP SDK for HTML to PDF Server

## Installation

```bash
composer require ziyoren/html-pdf
```

## Quick Start

```php
use Ziyoren\HtmlPdf\PdfClient;

$client = new PdfClient('http://localhost:3000', 'your-api-key');

// Sync URL to PDF
$result = $client->sync()->convertUrl('https://example.com');
echo $result->pdfUrl;
```

## Documentation

See [API Documentation](docs/api.md)
