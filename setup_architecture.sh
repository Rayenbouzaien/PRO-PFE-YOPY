#!/bin/bash

echo "🚀 Bootstrapping Professional DDD Architecture for YOPY..."

# 1. Create Public & Config directories
mkdir -p public/assets/{css,images,js}
mkdir -p config
mkdir -p qa-docs

# 2. Create the Domain Layer (The Core Business Logic)
# Domain: Child
mkdir -p src/Domain/Child/{Entity,Repository,Exception,Service}
# Domain: Parent
mkdir -p src/Domain/Parent/{Entity,Repository,Exception,Service}
# Domain: Game
mkdir -p src/Domain/Game/{Entity,Repository,Exception,Service}
# Domain: Admin
mkdir -p src/Domain/Admin/{Entity,Repository,Exception}
# Domain: AI
mkdir -p src/Domain/AI/{Service,Exception}
# Domain: Shared (for common value objects or interfaces)
mkdir -p src/Domain/Shared

# 3. Create Application Layer (Use Cases)
mkdir -p src/Application/{Child,Parent,Game,Admin,AI}

# 4. Create Infrastructure Layer (Database, Auth, external APIs)
mkdir -p src/Infrastructure/{Persistence,Auth,Database}

# 5. Create Tests directories
mkdir -p tests/{Unit,Integration}

# --- Create Placeholder Files ---

# Public entry point and styles
touch public/index.php
touch public/assets/css/style.css

# Config
touch config/database.php

# Create .gitkeep files so Git tracks the empty folders
find src tests public config qa-docs -type d -empty -exec touch {}/.gitkeep \;

# Generate a basic composer.json for PSR-4 Autoloading
cat <<EOT > composer.json
{
    "name": "yopy/pro-pfe",
    "description": "Professional DDD Architecture for YOPY",
    "autoload": {
        "psr-4": {
            "App\\\\": "src/"
        }
    },
    "autoload-dev": {
        "psr-4": {
            "Tests\\\\": "tests/"
        }
    },
    "require": {}
}
EOT

# Generate QA Docs placeholders
touch qa-docs/validation-analysis.md
touch qa-docs/validation-scope.md

touch README.md

echo "✅ Architecture successfully generated!"
echo "Run 'composer dump-autoload' to initialize your namespace mapping."