# renovate: datasource=github-releases depName=fclairamb/solidping
SOLIDPING_VERSION = v0.62.1

SOLIDPING_IMAGE = ghcr.io/fclairamb/solidping:$(SOLIDPING_VERSION:v%=%)
TEST_PORT ?= 4000
TEST_CONTAINER = solidping-php-test

# Without a local PHP/Composer, run them through Docker. A Docker-run PHP reaches the test
# server through the host.
ifeq ($(shell command -v php 2>/dev/null),)
PHP = docker run --rm -v "$(CURDIR)":/app -w /app -e SOLIDPING_URL -e SOLIDPING_ORG -e SOLIDPING_TOKEN -e SOLIDPING_LOG --add-host host.docker.internal:host-gateway php:8.4-cli php
COMPOSER = docker run --rm -v "$(CURDIR)":/app -w /app composer:2 composer
TEST_HOST = host.docker.internal
else
PHP = php
COMPOSER = composer
TEST_HOST = localhost
endif

.PHONY: install generate lint fix stan test test-server test-server-stop check

install:
	$(COMPOSER) install --no-interaction

# Downloads the OpenAPI spec of SOLIDPING_VERSION and regenerates src/Generated.
generate:
	curl -fsSL -o openapi.yaml https://raw.githubusercontent.com/fclairamb/solidping/$(SOLIDPING_VERSION)/server/internal/app/openapi/openapi.yaml
	$(PHP) tools/generate.php openapi.yaml src/Generated $(SOLIDPING_VERSION)
	$(PHP) vendor/bin/php-cs-fixer fix src/Generated --quiet

lint:
	$(COMPOSER) validate --strict
	$(PHP) vendor/bin/php-cs-fixer fix --dry-run --diff

fix:
	$(PHP) vendor/bin/php-cs-fixer fix

stan:
	$(PHP) vendor/bin/phpstan analyse --memory-limit=1G

# Needs `make test-server` first (a SolidPing in test mode on port $(TEST_PORT)). SOLIDPING_TOKEN is left
# unset on purpose: tests/bootstrap.php then logs in and creates a pat_ token (the seeded `test` is not a valid bearer).
test:
	SOLIDPING_URL=http://$(TEST_HOST):$(TEST_PORT) SOLIDPING_ORG=test $(PHP) vendor/bin/phpunit

# SolidPing in test mode: in-memory SQLite, org "test", seeded user test@test.com / test.
test-server:
	-docker rm -f $(TEST_CONTAINER) >/dev/null 2>&1
	docker run -d --name $(TEST_CONTAINER) -e SP_RUN_MODE=test -p $(TEST_PORT):4000 $(SOLIDPING_IMAGE)
	@for i in $$(seq 1 60); do \
		curl -fsS http://localhost:$(TEST_PORT)/api/mgmt/health >/dev/null 2>&1 && echo "SolidPing is up" && exit 0; \
		sleep 1; \
	done; echo "SolidPing did not start"; docker logs $(TEST_CONTAINER); exit 1

test-server-stop:
	-docker rm -f $(TEST_CONTAINER)

check: lint stan test
