<?php

namespace app\exceptions;

/**
 * Exception thrown during loan request processing.
 *
 * Used when an error occurs while processing loan requests,
 * such as database issues or processing logic failures.
 * Returns HTTP 500 Internal Server Error.
 */
class ProcessorException extends LoanException
{
    /**
     * {@inheritdoc}
     */
    protected $httpStatusCode = 500;

    /**
     * Constructor for processor exception.
     *
     * @param string $message The error message
     * @param int $code The error code
     */
    public function __construct(
        string $message = 'Error processing loan requests',
        int $code = 0
    ) {
        parent::__construct($message, $code);
    }
}
