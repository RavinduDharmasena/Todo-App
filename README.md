Instructions
1. Docker is a prerequisite for this project
2. Then run "docker compose build"
3. Then run "docker compose up -d"
4. Then run "docker exec -it todo-backend php artisan migrate --seed"
5. Open "http://localhost:8080/" to see the frontend.