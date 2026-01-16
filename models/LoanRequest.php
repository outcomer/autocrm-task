<?php

namespace app\models;

use app\exceptions\UserHasApprovedLoanException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * LoanRequest model represents a loan request in the system.
 *
 * This model manages loan requests submitted by users, including validation,
 * status tracking, and business logic checks.
 *
 * @property int $id Loan request ID
 * @property int $user_id User ID
 * @property int $amount Loan amount
 * @property int $term Loan term in days
 * @property string $status Request status (pending, approved, declined)
 * @property string $created_at Creation timestamp
 * @property string $updated_at Update timestamp
 */
class LoanRequest extends ActiveRecord
{
    /**
     * Loan request status constants
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_DECLINED = 'declined';

    /**
     * Minimum loan amount
     */
    public const MIN_AMOUNT = 100;

    /**
     * Maximum loan term in days
     */
    public const MAX_TERM = 365;

    /**
     * Minimum loan term in days
     */
    public const MIN_TERM = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'loan_requests';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('CURRENT_TIMESTAMP'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            // Required fields
            [['user_id', 'amount', 'term'], 'required'],

            // Data types
            [['user_id', 'amount', 'term'], 'integer'],
            [['status'], 'string'],

            // Value constraints
            ['user_id', 'integer', 'min' => 1],
            ['amount', 'integer', 'min' => self::MIN_AMOUNT],
            ['term', 'integer', 'min' => self::MIN_TERM, 'max' => self::MAX_TERM],
            ['status', 'in', 'range' => [self::STATUS_PENDING, self::STATUS_APPROVED, self::STATUS_DECLINED]],

            // Custom validation for duplicate approved loans
            ['user_id', 'validateUserApprovedLoans'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'amount' => 'Amount',
            'term' => 'Term',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Validates that user does not have an already approved loan.
     *
     * @param string $attribute The attribute being validated
     */
    public function validateUserApprovedLoans(string $attribute): void
    {
        // Skip validation if record is being updated (not new)
        if (!$this->isNewRecord) {
            return;
        }

        // Check if user already has an approved loan
        if ($this->hasApprovedLoan($this->user_id)) {
            $this->addError($attribute, 'User already has an approved loan');
        }
    }

    /**
     * Checks if a user has an approved loan.
     *
     * @param int $userId The user ID to check
     * @return bool True if user has an approved loan, false otherwise
     */
    public static function hasApprovedLoan(int $userId): bool
    {
        return self::findOne([
            'user_id' => $userId,
            'status' => self::STATUS_APPROVED,
        ]) !== null;
    }

    /**
     * Gets all statuses as array for selection.
     *
     * @return array Array of status constants
     */
    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_DECLINED => 'Declined',
        ];
    }

    /**
     * Checks if request status is pending.
     *
     * @return bool True if status is pending
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Checks if request status is approved.
     *
     * @return bool True if status is approved
     */
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Checks if request status is declined.
     *
     * @return bool True if status is declined
     */
    public function isDeclined(): bool
    {
        return $this->status === self::STATUS_DECLINED;
    }
}
