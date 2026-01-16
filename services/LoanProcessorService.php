<?php

namespace app\services;

use app\exceptions\ProcessorException;
use app\models\LoanRequest;
use Yii;
use yii\db\Expression;

/**
 * Service for processing loan requests.
 *
 * This service handles the processing of pending loan requests, including
 * approval/decline decisions, delay simulation, and data persistence.
 */
class LoanProcessorService
{
    /**
     * Approval probability in percentage
     */
    public const APPROVAL_PROBABILITY = 10;

    /**
     * Processes all pending loan requests.
     *
     * Fetches pending requests and processes each one, making random approval decisions
     * with specified delay to simulate processing time.
     *
     * @param int $delay Delay in seconds for each request processing
     * @return int Number of processed requests
     * @throws ProcessorException If processing fails
     */
    public function processRequests(int $delay = 0): int
    {
        try {
            // Get all pending requests
            $requests = LoanRequest::find()
                ->where(['status' => LoanRequest::STATUS_PENDING])
                ->all();

            $processedCount = 0;

            foreach ($requests as $request) {
                // Simulate processing delay
                if ($delay > 0) {
                    sleep($delay);
                }

                // Make approval decision
                $isApproved = $this->makeApprovalDecision($request);

                // Check if user already has an approved loan
                if ($isApproved && LoanRequest::hasApprovedLoan($request->user_id)) {
                    // Decline the request if user already has an approved one
                    $request->status = LoanRequest::STATUS_DECLINED;
                } else {
                    // Set status based on decision
                    $request->status = $isApproved
                        ? LoanRequest::STATUS_APPROVED
                        : LoanRequest::STATUS_DECLINED;
                }

                // Update the record
                if (!$request->save()) {
                    Yii::error(
                        "Failed to save loan request #{$request->id}: " .
                        json_encode($request->getErrors()),
                        'loan.processor'
                    );
                    throw new ProcessorException("Failed to save loan request #{$request->id}");
                }

                $processedCount++;

                // Log processing result
                Yii::info(
                    "Processed loan request #{$request->id} - Status: {$request->status}",
                    'loan.processor'
                );
            }

            return $processedCount;
        } catch (ProcessorException $e) {
            throw $e;
        } catch (\Exception $e) {
            Yii::error(
                "Unexpected error in loan processor: {$e->getMessage()}",
                'loan.processor'
            );
            throw new ProcessorException("Failed to process loan requests: {$e->getMessage()}");
        }
    }

    /**
     * Makes a random approval decision for a loan request.
     *
     * Uses APPROVAL_PROBABILITY constant to determine approval chance.
     * 10% chance of approval, 90% chance of decline.
     *
     * @param LoanRequest $request The loan request to make decision for
     * @return bool True if approved, false if declined
     */
    private function makeApprovalDecision(LoanRequest $request): bool
    {
        // Generate random number between 1 and 100
        $randomNumber = random_int(1, 100);

        // Approve if random number is less than or equal to approval probability
        return $randomNumber <= self::APPROVAL_PROBABILITY;
    }
}
