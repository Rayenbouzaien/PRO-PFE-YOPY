#!/bin/bash
# setup_games.sh — Replaces existing games with GameZone-inspired versions

# Set ROOT to current directory
ROOT="."

# Ensure core directories exist
mkdir -p "$ROOT/views/child/games"
mkdir -p "$ROOT/public/js/games"

# New list of 18 games mapped from the GameZone repository
GAMES=(
  "memory_game" ##
  "simon_says" ##
  "sudoku_pro" ##
  "tic_tac_toe" ##
  "whack_a_mole" ##
  "snake_retro" ##
  "math_sprint" ##
  "word_scramble" ##worldly
  "spelling_bee" ##
  "tetris_block" ##
  "maze_runner" ##
  "tile_puzzle" ##puzzle game change art.png before pushing
  "hangman_quest" ##
  "tower_blocks" ##
  "canon_defender" ##
  "cut_the_rope" ##
  "synonym_challenge" ##

)

# Remove old files if necessary (optional, proceed with caution)
# rm -rf "$ROOT/views/child/games/*"
# rm -rf "$ROOT/games/*"
# rm -rf "$ROOT/public/js/games/*"

for game in "${GAMES[@]}"; do
  # Frontend View
  touch "$ROOT/views/child/games/${game}.php"
  
  # Backend Logic
  mkdir -p "$ROOT/games/${game}"
  touch "$ROOT/games/${game}/${game}_backend.php"
  
  # JS Engine
  touch "$ROOT/public/js/games/${game}.js"
done

# Shared tracking infrastructure
touch "$ROOT/public/js/games/BehaviorCollector.js"
touch "$ROOT/public/js/games/GameEngine.js"

echo "✓ Setup complete: 18 new games created based on GameZone repository."