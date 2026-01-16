<?php

namespace app\controllers;

use app\exceptions\LoanValidationException;
use app\models\LoanRequest;
use Yii;
use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use yii\rest\Controller;
use yii\web\Response;

/**
 * API controller for loan requests submission.
 *
 * Handles POST requests to submit new loan applications.
 * All responses are returned in JSON format.
 */
class RequestsController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'contentNegotiator' => [
                'class' => ContentNegotiator::class,
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
            'verbFilter' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Disables CSRF validation for API endpoints.
     *
     * {@inheritdoc}
     */
    public function beforeAction($action): bool
    {
        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }

    /**
     * Handles POST request to create a new loan request.
     *
     * Expected JSON body:
     * {
     *     "user_id": 1,
     *     "amount": 3000,
     *     "term": 30
     * }
     *
     * Success response (HTTP 201):
     * {
     *     "result": true,
     *     "id": 42
     * }
     *
     * Error response (HTTP 400):
     * {
     *     "result": false
     * }
     *
     * @return array JSON response
     * @throws LoanValidationException If validation fails
     */
    public function actionCreate(): array
    {
        // Parse JSON request body
        $data = Yii::$app->request->getBodyParams();

        // Create new model instance
        $model = new LoanRequest();

        // Check if user already has an approved loan
        if (isset($data['user_id']) && LoanRequest::hasApprovedLoan($data['user_id'])) {
            throw new LoanValidationException('User already has an approved loan');
        }

        // Load data into model
        $model->setAttributes($data);

        // Validate model
        if (!$model->validate()) {
            throw new LoanValidationException('Loan request validation failed: ' .
                json_encode($model->getErrors()));
        }

        // Save model (without validation since we already validated)
        if (!$model->save(false)) {
            throw new LoanValidationException('Failed to save loan request');
        }

        // Set HTTP status code to 201 Created
        Yii::$app->response->statusCode = 201;

        // Return success response
        return [
            'result' => true,
            'id' => $model->id,
        ];
    }
}
