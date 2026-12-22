up:
	docker compose up -d

wait:
	@echo "Waiting for app to be ready..."
	@until docker compose exec -T app curl -sf http://localhost/login > /dev/null 2>&1; do \
		printf '.'; \
		sleep 2; \
	done
	@echo ""
	@echo "App is ready."

up-wait: up wait

.PHONY: up wait up-wait
