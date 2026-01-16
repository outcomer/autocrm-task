<?php

use yii\db\Migration;

/**
 * Creates the loan_requests table.
 * 
 * This migration creates the main table for loan request management with all necessary fields
 * and indexes for optimal performance.
 */
class m250115_120000_create_loan_requests_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        // Create loan_requests table
        $this->createTable('loan_requests', [
            'id' => $this->primaryKey()->comment('Loan request ID'),
            'user_id' => $this->integer()->notNull()->comment('User ID who submitted the request'),
            'amount' => $this->integer()->notNull()->comment('Loan amount requested'),
            'term' => $this->integer()->notNull()->comment('Loan term in days'),
            'status' => $this->string(20)
                ->defaultValue('pending')
                ->notNull()
                ->comment('Loan request status (pending, approved, declined)'),
            'created_at' => $this->timestamp()
                ->defaultExpression('CURRENT_TIMESTAMP')
                ->notNull()
                ->comment('Request creation timestamp'),
            'updated_at' => $this->timestamp()
                ->defaultExpression('CURRENT_TIMESTAMP')
                ->notNull()
                ->comment('Request update timestamp'),
        ]);

        // Create indexes for better query performance
        $this->createIndex('idx_user_id', 'loan_requests', 'user_id');
        $this->createIndex('idx_status', 'loan_requests', 'status');
        $this->createIndex('idx_created_at', 'loan_requests', 'created_at');
        
        // Create composite index for common query patterns
        $this->createIndex('idx_user_status', 'loan_requests', ['user_id', 'status']);
    }

    /**
     * {@inheritdoc}
     */
    public function down()
    {
        // Drop all indexes
        $this->dropIndex('idx_user_id', 'loan_requests');
        $this->dropIndex('idx_status', 'loan_requests');
        $this->dropIndex('idx_created_at', 'loan_requests');
        $this->dropIndex('idx_user_status', 'loan_requests');
        
        // Drop table
        $this->dropTable('loan_requests');
    }
}