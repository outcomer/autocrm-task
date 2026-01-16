<?php

namespace app\exceptions;

/**
 * Exception thrown when user already has an approved loan.
 *
 * According to business logic, a user cannot have more than one approved loan at a time.
 * Returns HTTP 400 Bad Request.
 */
class UserHasApprovedLoanException extends LoanException
{
    /**
     * {@inheritdoc}
     */
    protected $httpStatusCode = 400;

    /**
     * Constructor for user approved loan exception.
     *
     * @param int $userId The user ID who already has an approved loan
     * @param int $code The error code
     */
    public function __construct(
        int $userId,
        int $code = 0
    ) {
        $message = "User #{$userId} already has an approved loan";
        parent::__construct($message, $code);
    }
}
