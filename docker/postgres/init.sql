-- Initial database setup for loan application
-- This script is executed when PostgreSQL container starts

-- Create extensions if needed
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- Set timezone
SET timezone = 'UTC';

-- Create indexes for better performance (will be applied after tables are created by migrations)
-- These are placeholder commands that will be executed after Yii2 migrations run