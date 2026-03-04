# ✦ YOPY — Domain Model

This document defines the conceptual structure of YOPY’s domain layer, including entities, value objects, aggregates, and their relationships. It serves as the foundation for business logic, data modeling, and AI integration.

## 1. Core Entities

### 1.1 User
Represents a system participant (child, parent, or guardian).

**Attributes:**
- `userId: UUID` — Unique identifier.
- `name: String`
- `role: Enum {Child, Parent, Guardian}`
- `age: Integer`
- `preferences: PreferenceSet`
- `interactionHistory: List<Interaction>`

**Relationships:**
- 1 User → *many* Interactions
- 1 User → 1 EmotionProfile
- 1 Parent → *many* Children

---

### 1.2 Interaction
Represents an event between a user and the platform (game, learning module, AI conversation).

**Attributes:**
- `interactionId: UUID`
- `timestamp: DateTime`
- `type: Enum {Game, Learning, Social, Emotional}`
- `content: JSON` — Raw event data.
- `emotionDetected: EmotionState` — Optional, inferred via AI engine.

**Relationships:**
- 1 Interaction → 1 User
- 1 Interaction → 0..1 EmotionState
- 1 Interaction → 0..n DecisionOutcome

---

### 1.3 EmotionState
Represents the current emotional state inferred from user interactions.

**Attributes:**
- `emotionId: UUID`
- `valence: Float` — [-1.0, 1.0], negative to positive.
- `arousal: Float` — [0.0, 1.0], low to high.
- `dominantEmotion: Enum {Joy, Sadness, Anger, Fear, Surprise, Neutral}`
- `confidence: Float` — Probability score.

**Relationships:**
- 1 EmotionState → 1 User
- 1 EmotionState → 0..n DecisionOutcome

---

### 1.4 DecisionOutcome
Represents an action taken by the system in response to user emotion or interaction.

**Attributes:**
- `decisionId: UUID`
- `ruleApplied: String` — Reference to decision-tree.md
- `timestamp: DateTime`
- `outcomeType: Enum {Feedback, Recommendation, Alert, GameAdjustment}`
- `parameters: JSON`

**Relationships:**
- 1 DecisionOutcome → 1 Interaction
- 1 DecisionOutcome → 0..1 EmotionState

---

### 1.5 PreferenceSet (Value Object)
Represents user-configurable settings and behavioral preferences.

**Attributes:**
- `learningStyle: Enum {Visual, Auditory, Kinesthetic}`
- `difficultyLevel: Enum {Easy, Medium, Hard}`
- `notificationSettings: NotificationConfig`
- `privacySettings: PrivacyConfig`

**Relationships:**
- Aggregated by User
- Immutable value object — changes create a new instance.

---

### 1.6 NotificationConfig & PrivacyConfig (Value Objects)
- Encapsulate user-specific configuration for alerts, notifications, and privacy controls.
- Immutable and strongly typed.

---

## 2. Aggregates

- **User Aggregate:** `User` is the root; includes `PreferenceSet`, `EmotionProfile`, and `InteractionHistory`.
- **Interaction Aggregate:** `Interaction` is the root; includes `EmotionState` and `DecisionOutcome`.

---

## 3. Relationships Diagram (Simplified)

---

## 4. Notes

- All IDs use UUIDs for consistency and scalability.
- EmotionState and DecisionOutcome entities link deterministic (decision-tree.md) and probabilistic (dempster-shafer.md) reasoning modules.
- Value objects are immutable to ensure consistency and thread safety.
- Domain model supports extension for multi-child households, adaptive AI modules, and parental monitoring features.