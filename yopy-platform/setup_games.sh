#!/bin/bash
# setup_games.sh — Crée la structure de tous les jeux YOPY

# FIX 1: Set ROOT to current directory since you are already inside yopy-platform
ROOT="."

# FIX 2: Create the main frontend and JS directories before creating files
mkdir -p "$ROOT/views/child/games"
mkdir -p "$ROOT/public/js/games"

GAMES=(
  memory_matrix pattern_builder mini_sudoku logic_gates
  tap_the_light color_switch avoid_obstacles
  quick_math word_builder science_quiz shape_geometry
  block_fit maze_escape jigsaw_puzzle bridge_builder
  mini_quest treasure_hunt emotion_island
)

for game in "${GAMES[@]}"; do
  # Frontend
  touch "$ROOT/views/child/games/${game}.php"
  
  # Backend
  mkdir -p "$ROOT/games/${game}"
  touch "$ROOT/games/${game}/${game}_backend.php"
  
  # JS engine
  touch "$ROOT/public/js/games/${game}.js"
done

# Shared JS files
touch "$ROOT/public/js/games/BehaviorCollector.js"
touch "$ROOT/public/js/games/GameEngine.js"

echo "✓ Structure créée : ${#GAMES[@]} jeux × 3 fichiers"