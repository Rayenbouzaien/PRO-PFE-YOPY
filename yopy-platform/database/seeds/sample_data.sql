-- database/seeds/sample_data.sql
-- Sample data for YOPY platform development

USE yopy_platform;

-- Sample Users (1 parent, 2 children)
INSERT INTO users (username, email, password_hash, role) VALUES
('parent_alice', 'alice@example.com', '$2y$10$mockHashedPassword123456', 'parent'),
('child_leo', 'leo@example.com', '$2y$10$mockHashedPassword123456', 'child'),
('child_sophia', 'sophia@example.com', '$2y$10$mockHashedPassword123456', 'child');

-- Sample Parent
INSERT INTO parents (user_id) VALUES (1);

-- Sample Children (linked to parent 1)
INSERT INTO children (parent_id, nickname, age, avatar) VALUES
(1, 'Leo', 7, NULL),
(1, 'Sophia', 9, NULL);

-- Sample Characters (emotion-based buddy system)
INSERT INTO characters (name, avatar_image) VALUES
('Joy', 'joy.png'),
('Sadness', 'sadness.png'),
('Anger', 'anger.png'),
('Disgust', 'disgust.png'),
('Fear', 'fear.png'),
('Anxiety', 'anxiety.png');

-- Sample Games (with slug for URL-friendly lookup)
INSERT INTO games (slug, name, category, description) VALUES
('memory_game', 'Memory Game', 'Cognitive', 'Find matching pairs of animals'),
('tic_tac_toe', 'Tic Tac Toe', 'Strategy', 'Classic tic-tac-toe game'),
('simon_says', 'Simon Says', 'Memory', 'Repeat the color sequence'),
('math_sprint', 'Math Sprint', 'Mathematics', 'Quick mental math challenges'),
('spelling_bee', 'Spelling Bee', 'Language', 'Spell words correctly'),
('word_scramble', 'Word Scramble', 'Language', 'Unscramble jumbled words'),
('snake_retro', 'Snake Retro', 'Reflexes', 'Classic snake game'),
('hangman_quest', 'Hangman Quest', 'Language', 'Guess the hidden word'),
('maze_runner', 'Maze Runner', 'Navigation', 'Navigate through mazes'),
('image_puzzle', 'Image Puzzle', 'Cognitive', 'Complete image sliding puzzles'),
('canon_defender', 'Canon Defender', 'Strategy', 'Defend against incoming enemies'),
('cut_the_rope', 'Cut the Rope', 'Physics', 'Cut ropes to feed the creature'),
('sudoku_pro', 'Sudoku Pro', 'Logic', 'Fill the sudoku grid'),
('synonym_challenge', 'Synonym Challenge', 'Language', 'Find words with similar meanings'),
('tetris_block', 'Tetris Block', 'Reflexes', 'Stack falling blocks'),
('tile_puzzle', 'Tile Puzzle', 'Cognitive', 'Slide tiles to complete the picture'),
('tower_blocks', 'Tower Blocks', 'Strategy', 'Stack blocks to build towers'),
('whack_a_mole', 'Whack a Mole', 'Reflexes', 'Click the moles as they appear');

-- Sample Game Sessions (difficulty locked at start per BR-08)
INSERT INTO game_sessions (child_id, game_id, difficulty, start_time, end_time) VALUES
(1, 1, 'easy', '2024-03-20 10:00:00', '2024-03-20 10:05:30'),
(1, 1, 'medium', '2024-03-20 14:30:00', '2024-03-20 14:42:15'),
(2, 2, 'easy', '2024-03-21 09:15:00', '2024-03-21 09:22:45'),
(2, 3, 'hard', '2024-03-21 15:00:00', '2024-03-21 15:08:20');

-- Sample Scores (BR-05: session_id is UNIQUE)
INSERT INTO scores (session_id, points, completion_time, created_at) VALUES
(1, 150, 330, NOW()),
(2, 280, 735, NOW()),
(3, 95, 465, NOW()),
(4, 420, 500, NOW());
