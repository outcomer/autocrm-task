<?php

namespace app\exceptions;

use Exception;

/**
 * Base exception class for loan application.
 *
 * All custom exceptions related to loan processing should inherit from this class.
 */
class LoanException extends Exception
{
    /**
     * HTTP status code for this exception.
     *
     * @var int
     */
    protected $httpStatusCode = 500;

    /**
     * Returns the HTTP status code for this exception.
     *
     * @return int The HTTP status code
     */
    public function getHttpStatusCode(): int
    {
        return $this->httpStatusCode;
    }
}
