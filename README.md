# HtmlPdf

PHP SDK for HTML to PDF Server - 支持同步/异步 PDF 生成、任务管理和 Webhook 处理。

## 功能特性

- **同步转换** - URL/HTML 即时转换为 PDF
- **异步转换** - 后台任务队列处理，支持 Webhook 回调
- **任务管理** - 查询任务状态、获取任务列表
- **Webhook 支持** - 解析回调数据、签名验证
- **完整异常处理** - 具体的异常类型便于错误处理
- **强类型支持** - PHP 8.0+ 构造函数属性提升，IDE 友好

## 安装

```bash
composer require ziyoren/html-pdf
```

## 快速开始

```php
use Ziyoren\HtmlPdf\PdfClient;

$client = new PdfClient('http://localhost:3000', 'your-api-key');

// 同步转换 URL 为 PDF
$result = $client->sync()->convertUrl('https://example.com');
echo $result->pdfUrl;  // OSS PDF 下载链接
```

## 详细使用

### 初始化客户端

```php
use Ziyoren\HtmlPdf\PdfClient;

$client = new PdfClient(
    'http://localhost:3000',  // 服务器地址
    'your-api-key',           // API Key (必填)
    [
        'timeout' => 30,      // Guzzle HTTP 选项（可选）
        'connect_timeout' => 5,
    ]
);
```

### 同步转换

```php
use Ziyoren\HtmlPdf\Types\PdfOptions;
use Ziyoren\HtmlPdf\Types\Margin;

$options = new PdfOptions();
$options->fileName = 'document.pdf';
$options->format = 'A4';
$options->margin = new Margin('20px', '20px', '20px', '20px');
$options->printBackground = true;
$options->landscape = false;

// URL 转 PDF
$result = $client->sync()->convertUrl('https://example.com', $options);
echo $result->pdfUrl;      // PDF 下载链接
echo $result->fileName;    // 文件名
echo $result->fileSize;    // 文件大小（字节）

// HTML 转 PDF
$html = '<h1>Hello PDF</h1><p>This is a test.</p>';
$result = $client->sync()->convertHtml($html, $options);
```

### 异步转换

```php
$options = new PdfOptions();
$options->fileName = 'document.pdf';
$options->webhookUrl = 'https://my-server.com/webhook';

// 创建异步任务
$task = $client->async()->createFromUrl('https://example.com', $options);
echo $task->taskId;     // 任务 ID
echo $task->pdfUrl;     // 预估的 PDF 链接（任务完成后可用）
echo $task->checkUrl;   // 状态查询 URL

// 使用 HTML
$task = $client->async()->createFromHtml('<h1>Hello</h1>', $options);
```

### 任务管理

```php
use Ziyoren\HtmlPdf\Types\TaskStatus;

// 查询单个任务
$task = $client->tasks()->get('task_abc123xyz');
echo $task->status->value;  // pending, processing, completed, failed

if ($task->status === TaskStatus::COMPLETED) {
    echo $task->result['pdfUrl'];  // PDF 链接
}

if ($task->status === TaskStatus::FAILED) {
    echo $task->error;  // 错误信息
}

// 获取任务列表
$tasks = $client->tasks()->list(null, 10, 0);
foreach ($tasks->tasks as $task) {
    echo $task->id . ': ' . $task->status->value . "\n";
}

// 按状态过滤
$completed = $client->tasks()->list(TaskStatus::COMPLETED, 10, 0);
$pending = $client->tasks()->list(TaskStatus::PENDING, 10, 0);
```

### Webhook 处理

```php
// 解析 Webhook 回调数据
$payload = $client->webhook()->parse($requestBody);
echo $payload->taskId;        // 任务 ID
echo $payload->status->value;  // completed 或 failed
echo $payload->completedAt;   // 完成时间

// 验证 Webhook 签名（如服务器配置）
$isValid = $client->webhook()->validate($body, $signature, $secret);
if ($isValid) {
    // 处理有效的 webhook
}
```

### 异常处理

```php
use Ziyoren\HtmlPdf\Exceptions\ValidationException;
use Ziyoren\HtmlPdf\Exceptions\AuthenticationException;
use Ziyoren\HtmlPdf\Exceptions\NotFoundException;
use Ziyoren\HtmlPdf\Exceptions\RateLimitException;
use Ziyoren\HtmlPdf\Exceptions\ServerException;
use Ziyoren\HtmlPdf\Exceptions\NetworkException;

try {
    $result = $client->sync()->convertUrl('https://example.com');
} catch (ValidationException $e) {
    // 400: 参数验证失败
    echo 'Invalid parameters: ' . $e->getMessage();
} catch (AuthenticationException $e) {
    // 401: API Key 无效
    echo 'Authentication failed: ' . $e->getMessage();
} catch (NotFoundException $e) {
    // 404: 任务不存在
    echo 'Task not found: ' . $e->getMessage();
} catch (RateLimitException $e) {
    // 429: 请求频率过高
    echo 'Rate limit exceeded';
} catch (ServerException $e) {
    // 500+: 服务器内部错误
    echo 'Server error: ' . $e->getMessage();
} catch (NetworkException $e) {
    // 网络连接问题
    echo 'Network error: ' . $e->getMessage();
}
```

## API 参考

### PdfClient

主入口类，管理所有资源访问。

| 方法 | 返回类型 | 说明 |
|------|---------|------|
| `sync()` | `SyncResource` | 同步转换操作 |
| `async()` | `AsyncResource` | 异步转换操作 |
| `tasks()` | `TaskResource` | 任务管理 |
| `webhook()` | `WebhookResource` | Webhook 处理 |

### SyncResource

| 方法 | 参数 | 返回类型 |
|------|------|---------|
| `convertUrl($url, $options)` | string, PdfOptions | SyncResult |
| `convertHtml($html, $options)` | string, PdfOptions | SyncResult |

### AsyncResource

| 方法 | 参数 | 返回类型 |
|------|------|---------|
| `createFromUrl($url, $options)` | string, PdfOptions | AsyncTask |
| `createFromHtml($html, $options)` | string, PdfOptions | AsyncTask |

### TaskResource

| 方法 | 参数 | 返回类型 |
|------|------|---------|
| `get($taskId)` | string | Task |
| `list($status, $limit, $offset)` | TaskStatus, int, int | TaskList |

### WebhookResource

| 方法 | 参数 | 返回类型 |
|------|------|---------|
| `parse($body)` | string | WebhookPayload |
| `validate($body, $signature, $secret)` | string, string, string | bool |

## 配置选项

### PdfOptions

| 属性 | 类型 | 默认值 | 说明 |
|------|------|--------|------|
| `fileName` | ?string | null | 输出文件名 |
| `format` | ?string | 'A4' | 纸张格式 |
| `margin` | ?Margin | null | 页边距 |
| `printBackground` | ?bool | true | 打印背景 |
| `landscape` | ?bool | false | 横向模式 |
| `scale` | ?float | 1.0 | 缩放比例 |
| `uploadToOss` | ?bool | true | 上传到 OSS |
| `ossKeyPrefix` | ?string | null | OSS 路径前缀 |
| `webhookUrl` | ?string | null | Webhook 回调 URL |

### Margin

| 属性 | 类型 | 默认值 |
|------|------|--------|
| `top` | ?string | '20px' |
| `right` | ?string | '20px' |
| `bottom` | ?string | '20px' |
| `left` | ?string | '20px' |

## 要求

- PHP 8.0 或更高版本
- Guzzle HTTP 7.0 或更高版本

## 许可证

MIT License
