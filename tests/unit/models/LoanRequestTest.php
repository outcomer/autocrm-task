<?php

namespace tests\unit\models;

use app\models\LoanRequest;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for LoanRequest model.
 * 
 * Tests model validation, constraints, status checking methods,
 * and business logic methods.
 */
class LoanRequestTest extends TestCase
{
    /**
     * Test successful model validation.
     * 
     * Tests that a model with valid data passes validation.
     */
    public function testValidationSuccess()
    {
        $model = new LoanRequest([
            'user_id' => 10,
            'amount' => 5000,
            'term' => 30,
        ]);

        $this->assertTrue($model->validate());
    }

    /**
     * Test required field validation.
     * 
     * Tests that validation fails when required fields are missing.
     */
    public function testValidationRequiredFields()
    {
        $model = new LoanRequest();

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('user_id', $model->errors);
        $this->assertArrayHasKey('amount', $model->errors);
        $this->assertArrayHasKey('term', $model->errors);
    }

    /**
     * Test minimum amount validation.
     * 
     * Tests that validation fails when amount is below minimum (100).
     */
    public function testValidationMinimumAmount()
    {
        $model = new LoanRequest([
            'user_id' => 10,
            'amount' => 50,  // Below minimum
            'term' => 30,
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('amount', $model->errors);
    }

    /**
     * Test maximum term validation.
     * 
     * Tests that validation fails when term exceeds maximum (365).
     */
    public function testValidationMaximumTerm()
    {
        $model = new LoanRequest([
            'user_id' => 10,
            'amount' => 5000,
            'term' => 400,  // Exceeds maximum
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('term', $model->errors);
    }

    /**
     * Test isPending() method.
     * 
     * Tests that isPending() correctly identifies pending requests.
     */
    public function testIsPendingMethod()
    {
        $model = new LoanRequest([
            'status' => LoanRequest::STATUS_PENDING,
        ]);

        $this->assertTrue($model->isPending());
        $this->assertFalse($model->isApproved());
        $this->assertFalse($model->isDeclined());
    }

    /**
     * Test isApproved() method.
     * 
     * Tests that isApproved() correctly identifies approved requests.
     */
    public function testIsApprovedMethod()
    {
        $model = new LoanRequest([
            'status' => LoanRequest::STATUS_APPROVED,
        ]);

        $this->assertTrue($model->isApproved());
        $this->assertFalse($model->isPending());
        $this->assertFalse($model->isDeclined());
    }

    /**
     * Test isDeclined() method.
     * 
     * Tests that isDeclined() correctly identifies declined requests.
     */
    public function testIsDeclinedMethod()
    {
        $model = new LoanRequest([
            'status' => LoanRequest::STATUS_DECLINED,
        ]);

        $this->assertTrue($model->isDeclined());
        $this->assertFalse($model->isPending());
        $this->assertFalse($model->isApproved());
    }

    /**
     * Test status constants.
     * 
     * Tests that status constants have expected values.
     */
    public function testStatusConstants()
    {
        $this->assertEquals('pending', LoanRequest::STATUS_PENDING);
        $this->assertEquals('approved', LoanRequest::STATUS_APPROVED);
        $this->assertEquals('declined', LoanRequest::STATUS_DECLINED);
    }

    /**
     * Test minimum amount constant.
     * 
     * Tests that minimum amount constant is correctly defined.
     */
    public function testMinimumAmountConstant()
    {
        $this->assertEquals(100, LoanRequest::MIN_AMOUNT);
    }

    /**
     * Test maximum term constant.
     * 
     * Tests that maximum term constant is correctly defined.
     */
    public function testMaximumTermConstant()
    {
        $this->assertEquals(365, LoanRequest::MAX_TERM);
    }
}