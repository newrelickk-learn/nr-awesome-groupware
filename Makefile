up:
	docker compose up -d

# Mac(arm64)上でlinux/amd64イメージをビルドする場合はこちらを使う。
# esbuildがRosettaエミュレーション下でクラッシュするためシングルスレッドで実行する。
build-mac:
	docker compose build --build-arg ESBUILD_WORKER_THREADS=0

up-mac: build-mac up

wait:
	@echo "Waiting for app to be ready..."
	@until docker compose exec -T app curl -sf http://localhost/login > /dev/null 2>&1; do \
		printf '.'; \
		sleep 2; \
	done
	@echo ""
	@echo "App is ready."

up-wait: up wait
up-mac-wait: up-mac wait

.PHONY: up build-mac up-mac wait up-wait up-mac-wait
