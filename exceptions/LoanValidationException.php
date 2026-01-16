<?php

namespace app\exceptions;

/**
 * Exception thrown when loan request validation fails.
 *
 * Used when incoming request data does not pass validation rules.
 * Returns HTTP 400 Bad Request.
 */
class LoanValidationException extends LoanException
{
    /**
     * {@inheritdoc}
     */
    protected $httpStatusCode = 400;

    /**
     * Constructor for validation exception.
     *
     * @param string $message The error message
     * @param int $code The error code
     */
    public function __construct(
        string $message = 'Validation error',
        int $code = 0
    ) {
        parent::__construct($message, $code);
    }
}
