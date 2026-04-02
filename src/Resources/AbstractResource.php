<?php

declare(strict_types=1);

namespace Ziyoren\HtmlPdf\Resources;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException as GuzzleServerException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use Ziyoren\HtmlPdf\Config;
use Ziyoren\HtmlPdf\Exceptions\AuthenticationException;
use Ziyoren\HtmlPdf\Exceptions\NetworkException;
use Ziyoren\HtmlPdf\Exceptions\NotFoundException;
use Ziyoren\HtmlPdf\Exceptions\RateLimitException;
use Ziyoren\HtmlPdf\Exceptions\ServerException;
use Ziyoren\HtmlPdf\Exceptions\ValidationException;

abstract class AbstractResource
{
    protected Client $httpClient;

    public function __construct(Config $config)
    {
        $this->httpClient = new Client($config->getHttpClientConfig());
    }

    protected function request(string $method, string $uri, array $options = []): array
    {
        try {
            $response = $this->httpClient->request($method, $uri, $options);
            $body = json_decode($response->getBody()->getContents(), true);
            return $body['data'] ?? $body;
        } catch (ClientException $e) {
            $this->handleClientException($e);
        } catch (GuzzleServerException $e) {
            $response = $e->getResponse();
            $body = json_decode($response->getBody()->getContents(), true);
            throw new ServerException(
                $body['message'] ?? 'Server error',
                $response->getStatusCode(),
                $body,
                $e
            );
        } catch (ConnectException $e) {
            throw new NetworkException('Network error: ' . $e->getMessage(), $e);
        } catch (RequestException $e) {
            throw new NetworkException('Request error: ' . $e->getMessage(), $e);
        }
    }

    protected function post(string $uri, array $data): array
    {
        return $this->request('POST', $uri, [
            'json' => $data,
        ]);
    }

    protected function get(string $uri, array $query = []): array
    {
        $options = [];
        if (!empty($query)) {
            $options['query'] = $query;
        }
        return $this->request('GET', $uri, $options);
    }

    private function handleClientException(ClientException $e): void
    {
        $response = $e->getResponse();
        $statusCode = $response->getStatusCode();
        $body = json_decode($response->getBody()->getContents(), true);
        $message = $body['message'] ?? $body['error'] ?? 'Request failed';

        match ($statusCode) {
            400 => throw new ValidationException($message, $body, $e),
            401 => throw new AuthenticationException($message, $body, $e),
            404 => throw new NotFoundException($message, $body, $e),
            429 => throw new RateLimitException($message, $body, $e),
            default => throw new ServerException($message, $statusCode, $body, $e),
        };
    }
}
