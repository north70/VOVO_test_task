.PHONY: up down restart setup logs shell

# Start the application containers
up:
	@echo "Starting application..."
	docker-compose up -d
	@echo "Application started."

# Stop the application containers
down:
	@echo "Stopping application..."
	docker-compose down
	@echo "Application stopped."

# Restart the application containers
restart:
	@echo "Restarting application..."
	docker-compose restart
	@echo "Application restarted."

# Setup the Laravel application inside the container
setup: up
	@echo "Running application setup..."
	docker-compose exec app composer run setup
	@echo "Application setup complete."

# View logs for the application containers
logs:
	@echo "Showing application logs..."
	docker-compose logs -f

# Get a shell into the main application container
shell:
	@echo "Connecting to application shell..."
	docker-compose exec app bash