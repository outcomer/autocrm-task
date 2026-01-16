.PHONY: help build up down logs test test-unit migrate clean restart shell

# Load environment variables from .env file
include .env
export

help:
	@echo "Loan API - Available commands:"
	@echo ""
	@echo "Build and start:"
	@echo "  make build        - Build Docker images"
	@echo "  make up           - Start all containers"
	@echo "  make down         - Stop all containers"
	@echo "  make restart      - Restart all containers"
	@echo ""
	@echo "Testing (auto-setup test DB):"
	@echo "  make test         - Run all unit tests"
	@echo "  make test-unit    - Run LoanRequest unit tests only"
	@echo "  make test-rebuild - Rebuild test suite and run tests"
	@echo ""
	@echo "Database:"
	@echo "  make migrate      - Run database migrations (production DB)"
	@echo ""
	@echo "Development:"
	@echo "  make shell        - Open PHP shell in container"
	@echo "  make logs         - Show Docker logs (last 50 lines)"
	@echo ""
	@echo "Cleanup:"
	@echo "  make clean        - Clean up Docker containers and images"
	@echo ""
	@echo "Installation:"
	@echo "  make install      - Build, start containers and run migrations"

build:
	docker-compose build

up:
	docker-compose up -d
	@echo "Containers started successfully!"
	@echo "API available at: http://localhost"
	@echo "Database: $(DB_NAME) on $(DB_HOST):$(DB_PORT)"

down:
	docker-compose down

restart: down up

logs:
	docker-compose logs --tail=50 -f

shell:
	docker-compose exec php bash

test:
	@make _setup-test-db
	docker-compose exec -T php vendor/bin/phpunit --testdox

_setup-test-db:
	@echo "Setting up test database..."
	docker-compose exec -T postgres psql -U $(DB_USER) -d postgres -c "SELECT pg_terminate_backend(pid) FROM pg_stat_activity WHERE datname='$(DB_NAME_TEST)' AND pid<>pg_backend_pid();"
	docker-compose exec -T postgres psql -U $(DB_USER) -d postgres -c "DROP DATABASE IF EXISTS $(DB_NAME_TEST);"
	docker-compose exec -T postgres psql -U $(DB_USER) -d postgres -c "CREATE DATABASE $(DB_NAME_TEST);"
	@echo "Running migrations on test database..."
	docker-compose exec -T -e YII_ENV=test php php yii migrate --interactive=0
	@echo "Test database ready!"

migrate:
	docker-compose exec php php yii migrate --interactive=0

clean:
	docker-compose down -v
	docker system prune -f
	@echo "Cleaned up Docker resources"

# API testing with curl
api-create-loan:
	@curl -X POST http://localhost/requests \
		-H "Content-Type: application/json" \
		-d "{\"user_id\":1,\"amount\":5000,\"term\":30}"

api-processor:
	@curl -X GET http://localhost/processor \
		-H "Content-Type: application/json"

# Installation
install: build up
	@echo "Installing Composer dependencies..."
	@docker-compose exec php composer install --optimize-autoloader
	@$(MAKE) migrate
	@echo ""
	@echo "✅ Installation complete!"
	@echo ""
	@echo "Test the API:"
	@echo "  make api-create-loan    - Create a test loan request"
	@echo "  make api-processor      - Process pending loans"
	@echo ""
	@echo "Run tests:"
	@echo "  make test               - Run unit tests (auto-setup test DB)"
