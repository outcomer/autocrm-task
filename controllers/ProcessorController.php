<?php

namespace app\controllers;

use app\exceptions\LoanValidationException;
use app\exceptions\ProcessorException;
use app\services\LoanProcessorService;
use Yii;
use yii\base\DynamicModel;
use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use yii\rest\Controller;
use yii\web\Response;

/**
 * API controller for loan requests processing.
 *
 * Handles GET requests to process pending loan applications.
 * Supports configurable delay for decision-making simulation.
 */
class ProcessorController extends Controller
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
                    'index' => ['GET'],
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
     * Handles GET request to process pending loan requests.
     *
     * Query parameter:
     * - delay (integer): Time in seconds to delay processing for each request
     *
     * Example: GET /processor?delay=5
     *
     * Success response (HTTP 200):
     * {
     *     "result": true
     * }
     *
     * @return array JSON response
     * @throws LoanValidationException If validation fails
     * @throws ProcessorException If processing fails
     */
    public function actionIndex(): array
    {
        // Validate delay parameter using DynamicModel
        $delay = (int) Yii::$app->request->get('delay', 0);

        $model = DynamicModel::validateData(
            ['delay' => $delay],
            [['delay', 'integer', 'min' => 0]]
        );

        if ($model->hasErrors()) {
            throw new LoanValidationException($model->getFirstError('delay'));
        }

        // Process requests using service
        $service = new LoanProcessorService();
        $service->processRequests($delay);

        // Return success response
        return [
            'result' => true,
        ];
    }
}
