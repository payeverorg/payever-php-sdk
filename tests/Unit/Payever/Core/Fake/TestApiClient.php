<?php

namespace Payever\Tests\Unit\Payever\Core\Fake;

use Payever\Sdk\Core\ApiClient;
use Payever\Sdk\Core\Base\RequestInterface;
use Payever\Sdk\Core\Base\ResponseInterface;

/**
 * Exposes the protected request helpers of ApiClient.
 */
class TestApiClient extends ApiClient
{
    public function callSend(RequestInterface $request, ?string $scope = null): ResponseInterface
    {
        return $this->send($request, $scope);
    }

    public function callFetch(RequestInterface $request, ?string $scope = null): string
    {
        return $this->fetch($request, $scope);
    }

    public function callDownload(string $fileUrl, string $savePath): void
    {
        $this->download($fileUrl, $savePath);
    }

    public function callUrl(string $template, ...$values): string
    {
        return $this->url($template, ...$values);
    }
}
