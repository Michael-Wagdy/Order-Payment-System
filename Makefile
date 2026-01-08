.PHONY: cs-fix

# Find all PHP files excluding vendor directory
PHP_FILES = $(shell find . -type f -name '*.php' -not -path '*/vendor/*' -not -path '*/node_modules/*' -not -path '*/bootstrap/cache/*' -not -path '*/storage/*' -not -path '*/_ide_helper*.php')

# PHP CS Fixer configuration
PHP_CS_FIXER = ./vendor/bin/php-cs-fixer
PHP_CS_CONFIG = .php-cs-fixer.dist.php

# Install PHP CS Fixer
cs-install:
	composer require --dev friendsofphp/php-cs-fixer


cs-check:
	$(PHP_CS_FIXER) fix --config=$(PHP_CS_CONFIG) --dry-run --diff --using-cache=no --stop-on-violation

# Fix coding standards
cs-fix:
	$(PHP_CS_FIXER) fix --config=$(PHP_CS_CONFIG) --using-cache=no

# Show help
help:
	@echo "\n\033[1;33mAvailable targets:\033[0m"
	@echo "\033[1;32m  cs-install\033[0m   - Install PHP CS Fixer"
	@echo "\033[1;32m  cs-init\033[0m      - Initialize PHP CS Fixer configuration"
	@echo "\033[1;32m  cs-check\033[0m     - Check coding standards (dry run)"
	@echo "\033[1;32m  cs-fix\033[0m       - Fix coding standards"
	@echo ""
	@echo "\033[1;33mExample usage:\033[0m"
	@echo "  make cs-install cs-init cs-fix"
	@echo ""

# Set default target
.DEFAULT_GOAL := help
