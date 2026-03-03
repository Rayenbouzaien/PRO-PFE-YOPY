#!/bin/bash

echo "Creating Yopy Architecture..."

# Root
mkdir -p yopy
cd yopy || exit

# ===============================
# APP STRUCTURE
# ===============================

mkdir -p app/Presentation/{Controller,View/{landing,auth,parent,child,character,game,report},Middleware}
mkdir -p app/Application/{Auth,Game,Emotion,Recommendation}
mkdir -p app/Domain/{User,Game,Interaction,Emotion/{Evidence,DecisionTree,DempsterShafer},Recommendation}
mkdir -p app/Infrastructure/{Persistence,Database,Session,Logging}

# ===============================
# CONTROLLERS
# ===============================

touch app/Presentation/Controller/LandingController.php
touch app/Presentation/Controller/AuthController.php
touch app/Presentation/Controller/ParentDashboardController.php
touch app/Presentation/Controller/ChildMenuController.php
touch app/Presentation/Controller/CharacterController.php
touch app/Presentation/Controller/GameController.php
touch app/Presentation/Controller/EmotionReportController.php

# ===============================
# MIDDLEWARE
# ===============================

touch app/Presentation/Middleware/AuthMiddleware.php
touch app/Presentation/Middleware/RoleMiddleware.php

# ===============================
# VIEWS (with index placeholders)
# ===============================

for folder in landing auth parent child character game report
do
    touch app/Presentation/View/$folder/index.php
    touch app/Presentation/View/$folder/layout.php
done

# ===============================
# PUBLIC ENTRY
# ===============================

mkdir -p public
touch public/index.php
touch public/router.php

# ===============================
# TESTING STRUCTURE
# ===============================

mkdir -p tests/Unit/Domain/{Emotion,Interaction,Game}
mkdir -p tests/Unit/Application
mkdir -p tests/Integration/{Persistence,UseCases}
mkdir -p tests/Functional/Routing

# ===============================
# DOCUMENTATION
# ===============================

mkdir -p docs

touch docs/architecture.md
touch docs/domain-model.md
touch docs/emotion-model.md
touch docs/dempster-shafer.md
touch docs/decision-tree.md
touch docs/testing-strategy.md
touch docs/security.md

# ===============================
# ROOT CONFIG FILES
# ===============================

touch composer.json
touch phpunit.xml
touch README.md

echo "Yopy architecture created successfully."