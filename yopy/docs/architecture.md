# Yopy Project - Detailed Architecture

## 1. Overview

Yopy is a web platform designed to analyze user emotions through their interactions. The system uses rule-based AI (Decision Trees and Dempster-Shafer theory) to generate explainable emotional diagnostics and dynamically personalize the interface. It is implemented using PHP, JS, HTML, CSS, and Bootstrap.

---

## 2. Directory Structure

```
yopy/
├─ app/
│  ├─ Presentation/
│  │  ├─ Controller/
│  │  │  ├─ LandingController.php
│  │  │  ├─ AuthController.php
│  │  │  ├─ ParentDashboardController.php
│  │  │  ├─ ChildMenuController.php
│  │  │  ├─ CharacterController.php
│  │  │  ├─ GameController.php
│  │  │  └─ EmotionReportController.php
│  │  ├─ View/
│  │  │  ├─ landing/
│  │  │  │  ├─ index.php
│  │  │  │  └─ layout.php
│  │  │  ├─ auth/
│  │  │  ├─ parent/
│  │  │  ├─ child/
│  │  │  ├─ character/
│  │  │  ├─ game/
│  │  │  └─ report/
│  │  └─ Middleware/
│  │     ├─ AuthMiddleware.php
│  │     └─ RoleMiddleware.php
│  ├─ Application/
│  │  ├─ Auth/
│  │  ├─ Game/
│  │  ├─ Emotion/
│  │  └─ Recommendation/
│  ├─ Domain/
│  │  ├─ User/
│  │  ├─ Game/
│  │  ├─ Interaction/
│  │  ├─ Emotion/
│  │  │  ├─ Evidence/
│  │  │  ├─ DecisionTree/
│  │  │  └─ DempsterShafer/
│  │  └─ Recommendation/
│  └─ Infrastructure/
│     ├─ Persistence/
│     ├─ Database/
│     ├─ Session/
│     └─ Logging/
├─ public/
│  ├─ index.php
│  └─ router.php
├─ tests/
│  ├─ Unit/
│  │  ├─ Domain/
│  │  │  ├─ Emotion/
│  │  │  ├─ Interaction/
│  │  │  └─ Game/
│  │  └─ Application/
│  ├─ Integration/
│  │  ├─ Persistence/
│  │  └─ UseCases/
│  └─ Functional/
│     └─ Routing/
├─ docs/
│  ├─ architecture.md
│  ├─ domain-model.md
│  ├─ emotion-model.md
│  ├─ dempster-shafer.md
│  ├─ decision-tree.md
│  ├─ testing-strategy.md
│  └─ security.md
├─ composer.json
├─ phpunit.xml
└─ README.md
```

---

## 3. Layered Architecture

### 3.1 Presentation Layer

* **Controllers** handle HTTP requests, interact with Application layer, and render views.
* **Views** contain HTML templates and Bootstrap styling.
* **Middleware** ensures authentication and role-based access.

### 3.2 Application Layer

* Contains use cases orchestrating business logic.
* Delegates complex logic to Domain layer.
* Example: `EmotionAnalyzerUseCase` processes user interactions and outputs emotional diagnosis.

### 3.3 Domain Layer

* Core entities and business logic.
* **Emotion Module**:

  * **DecisionTree**: Determines probable emotions based on interaction patterns.
  * **Evidence**: Stores and evaluates input data for emotion analysis.
  * **DempsterShafer**: Combines uncertain evidence to generate final emotional diagnosis.
* **User, Game, Interaction, Recommendation Modules**: Define entities and domain rules.

### 3.4 Infrastructure Layer

* Handles database persistence, session management, logging, and other system-level services.

---

## 4. AI Emotion Engine

### 4.1 Decision Tree

* Rule-based structure.
* Input: User actions (click speed, choices, response times).
* Output: Probable emotion (happy, frustrated, confused, neutral).

### 4.2 Dempster-Shafer Theory

* Combines multiple uncertain pieces of evidence.
* Output: Weighted probabilities for each emotion.

### 4.3 Example Workflow

1. User completes a mini-game.
2. Controller sends user interaction data to Application layer.
3. EmotionUseCase calls DecisionTree and Evidence classes.
4. Dempster-Shafer engine combines results.
5. Controller renders emotion report in the View.

---

## 5. Testing Strategy

### 5.1 Unit Tests

* Test DecisionTree and Dempster-Shafer classes.
* Test controllers independently from views.

### 5.2 Integration Tests

* Validate end-to-end scenarios: input → AI → output.
* Ensure database persistence works correctly.

### 5.3 Functional / UI Tests

* Verify dashboards render correctly for parents and children.
* Check UI responsiveness with Bootstrap.
* Validate routing and role-based access.

---

## 6. Security

* Middleware enforces authentication and authorization.
* Sanitize all user inputs before processing.
* Use session management for login state.
* Avoid committing secrets; include `.env` and `.gitignore`.

---

## 7. Documentation

* `architecture.md`: Overall architecture and folder structure.
* `domain-model.md`: Entity relationships.
* `emotion-model.md`: Emotional analysis model.
* `decision-tree.md`: Decision tree rules.
* `dempster-shafer.md`: Evidence combination rules.
* `testing-strategy.md`: QA methodology.
* `security.md`: Security considerations and practices.
