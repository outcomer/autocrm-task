<?php

namespace app\components;

use app\exceptions\LoanException;
use app\exceptions\LoanValidationException;
use app\exceptions\ProcessorException;
use app\exceptions\UserHasApprovedLoanException;
use Yii;
use yii\base\ErrorException;
use yii\base\UserException;
use yii\web\ErrorHandler;
use yii\web\HttpException;
use yii\web\Response;

/**
 * Custom error handler for API responses.
 *
 * This handler ensures all errors and exceptions are returned in JSON format
 * with appropriate HTTP status codes and standardized structure.
 */
class ApiErrorHandler extends ErrorHandler
{
    /**
     * Renders the exception.
     *
     * Overrides the default behavior to always return JSON responses
     * instead of HTML error pages.
     *
     * @param \Exception|\Error $exception The exception to render
     */
    protected function renderException($exception)
    {
        // Set response format to JSON
        if (Yii::$app->has('response')) {
            $response = Yii::$app->getResponse();
            $response->format = Response::FORMAT_JSON;
        } else {
            $response = new Response();
            $response->format = Response::FORMAT_JSON;
        }

        // Determine HTTP status code
        $statusCode = $this->getHttpStatusCode($exception);
        $response->setStatusCode($statusCode);

        // Log the exception
        $this->logException($exception);

        // Build response data based on environment
        if (YII_DEBUG) {
            // Development: detailed error information
            $response->data = [
                'result' => false,
                'error' => [
                    'name' => get_class($exception),
                    'message' => $exception->getMessage(),
                    'code' => $exception->getCode(),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                    'trace' => $exception->getTraceAsString(),
                ],
            ];
        } else {
            // Production: minimal error information
            $response->data = [
                'result' => false,
            ];

            // Include message only for user-facing exceptions
            if ($this->isUserException($exception)) {
                $response->data['error'] = [
                    'message' => $exception->getMessage(),
                ];
            }
        }

        // Don't send response in test environment - just set the data
        if (YII_ENV !== 'test') {
            $response->send();
        }
    }

    /**
     * Determines the HTTP status code for an exception.
     *
     * @param \Exception|\Error $exception The exception
     * @return int HTTP status code
     */
    protected function getHttpStatusCode($exception): int
    {
        // Custom loan exceptions with HTTP status code
        if ($exception instanceof LoanException) {
            return $exception->getHttpStatusCode();
        }

        // Yii HTTP exceptions
        if ($exception instanceof HttpException) {
            return $exception->statusCode;
        }

        // Default to 500 Internal Server Error
        return 500;
    }

    /**
     * Checks if exception is user-facing.
     *
     * User exceptions are safe to display to end users.
     *
     * @param \Exception|\Error $exception The exception
     * @return bool True if user-facing exception
     */
    protected function isUserException($exception): bool
    {
        return $exception instanceof UserException
            || $exception instanceof LoanException
            || $exception instanceof HttpException;
    }

    /**
     * Logs an exception.
     *
     * @param \Exception|\Error $exception The exception to log
     */
    public function logException($exception): void
    {
        // Determine log level based on exception type
        if ($exception instanceof LoanValidationException) {
            // Validation errors are warnings (user input issues)
            Yii::warning(
                $this->formatExceptionForLog($exception),
                'loan.validation'
            );
        } elseif ($exception instanceof UserHasApprovedLoanException) {
            // Business logic violations are info level
            Yii::info(
                $this->formatExceptionForLog($exception),
                'loan.business'
            );
        } elseif ($exception instanceof ProcessorException) {
            // Processing errors are critical
            Yii::error(
                $this->formatExceptionForLog($exception),
                'loan.processor'
            );
        } else {
            // Other exceptions are errors
            Yii::error(
                $this->formatExceptionForLog($exception),
                'application'
            );
        }
    }

    /**
     * Formats exception for logging.
     *
     * @param \Exception|\Error $exception The exception
     * @return string Formatted exception message
     */
    protected function formatExceptionForLog($exception): string
    {
        return sprintf(
            "%s: %s in %s:%d\nStack trace:\n%s",
            get_class($exception),
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine(),
            $exception->getTraceAsString()
        );
    }
}
