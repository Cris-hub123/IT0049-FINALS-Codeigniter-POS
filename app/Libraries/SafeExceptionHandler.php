<?php
namespace App\Libraries;
use CodeIgniter\Debug\ExceptionHandlerInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class SafeExceptionHandler implements ExceptionHandlerInterface
{
    public function handle(Throwable $exception, RequestInterface $request, ResponseInterface $response, int $statusCode, int $exitCode): void
    {
        $statusCode = $statusCode >= 400 && $statusCode <= 599 ? $statusCode : 500;
        $message = match ($statusCode) {
            404 => 'The requested page or record could not be found.',
            400 => 'This request is invalid. Check the address or form and try again.',
            403 => 'This request is not allowed.',
            default => 'The request could not be completed. Please try again.',
        };
        while (ob_get_level() > 0 && (ob_get_status()['flags'] & PHP_OUTPUT_HANDLER_REMOVABLE)) ob_end_clean();
        $response->setStatusCode($statusCode)->setHeader('Cache-Control', 'no-store, private');
        if (str_contains($request->getHeaderLine('accept'), 'application/json')) {
            $response->setJSON(['status' => $statusCode, 'error' => $message]);
        } else {
            $response->setContentType('text/html')->setBody(view('errors/html/safe', ['statusCode' => $statusCode, 'safeMessage' => $message]));
        }
        $response->send();
        if (ENVIRONMENT !== 'testing') exit($exitCode);
    }
}
