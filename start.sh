#!/usr/bin/env bash
# Lance WishFlix. Seul prérequis : Docker Desktop démarré.
#   ./start.sh          installe (la 1re fois) puis démarre
#   ./start.sh --reset  remet la base à zéro avec les données de départ
set -e
cd "$(dirname "$0")"

docker info >/dev/null 2>&1 || { echo "Docker n'est pas démarré : ouvre Docker Desktop puis relance ./start.sh"; exit 1; }

# 1re fois : les dépendances PHP sont installées dans un conteneur (ni PHP ni Composer sur la machine)
if [ ! -x vendor/bin/sail ]; then
  docker run --rm -u "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:2 composer install --ignore-platform-reqs
fi
[ -f .env ] || cp .env.example .env

./vendor/bin/sail up -d --wait

# Reste d'un ancien « npm run dev » : sans ce serveur, les pages s'afficheraient sans CSS
rm -f public/hot

if ! grep -q '^APP_KEY=base64' .env; then
  ./vendor/bin/sail composer setup               # clé, base remplie, CSS compilés
else
  if [ "$1" = "--reset" ]; then
    ./vendor/bin/sail artisan migrate:fresh --seed
  else
    ./vendor/bin/sail artisan migrate            # applique les nouvelles migrations, sans effacer
  fi
  [ -d node_modules ] || ./vendor/bin/sail npm install --ignore-scripts
  ./vendor/bin/sail npm run build
fi

port=$(grep '^APP_PORT=' .env | cut -d= -f2)
echo
echo "WishFlix est prêt : http://localhost${port:+:$port}"
echo "Admin : admin@wishflix.com / admin1234    Joueur : demo@wishflix.com / demo1234"
echo "Arrêter : ./vendor/bin/sail down"
