College Sikhsha -- Dockerized Microservices Application
A college prediction web application converted into a containerized
microservices architecture using Docker, Docker Compose, PHP, MySQL, and
Nginx. The application supports user authentication and predicts
eligible colleges based on student scores.

Architecture
The application contains five services:

  Service             Responsibility
  frontend          Serves the PHP web interface
auth-service      Handles registration, login, profile, and logout
college-service   Provides the college prediction API
mysql-db          Stores user account data
gateway           Nginx API gateway that routes incoming requests

All services communicate over a Docker bridge network named
college-network. MySQL data is persisted in the mysql-data named
volume. The Nginx gateway exposes the application on port 80.
Technology Stack
- Cloud: AWS EC2 (Ubuntu)
- Containers: Docker
- Orchestration: Docker Compose
- Web server / API gateway: Nginx
- Backend: PHP 8.2
- Database: MySQL 8.0
- Version control: Git and GitHub
Project Structure
Web-Development-Project/
├── frontend/
│   ├── Dockerfile
│   ├── login.php
│   ├── home.php
│   ├── practice.php
│   ├── Login.css
│   ├── Login.js
│   ├── Home.css
│   └── jagran_logo1.jpg
├── services/
│   ├── auth/
│   │   ├── Dockerfile
│   │   ├── config/
│   │   ├── db.php
│   │   ├── index.php
│   │   └── .htaccess
│   └── college/
│       ├── Dockerfile
│       ├── index.php
│       └── .htaccess
├── database/
│   └── init.sql
├── gateway/
│   └── nginx.conf
├── docker-compose.yml
├── .env
├── .env.example
└── .gitignore
Features
- User registration and login
- Password hashing in the database
- Profile and logout API endpoints
- College eligibility prediction based on student scores
- Frontend-to-backend communication using HTTP APIs
- Nginx path-based routing
- Container-to-container communication
- Persistent MySQL storage using a Docker volume
- Multi-container deployment using Docker Compose
Prerequisites
- An Ubuntu server or local Linux environment
- Docker Engine
- Docker Compose plugin
- Git
Setup and Run
1. Clone the repository
git clone https://github.com/Om-Kute/College-Sikhsha-Microservices.git
cd College-Sikhsha-Microservices
2. Configure environment variables
Create your local .env file:
cp .env.example .env
nano .env
Set a strong database password:
DB_PASSWORD=ReplaceWithYourStrongPassword
Keep .env private. Never commit real credentials to GitHub.
3. Build and start the services
docker compose up -d --build
4. Check container status
docker compose ps
View logs:
docker compose logs -f
View logs for one service:
docker compose logs -f auth-service
5. Open the application
Visit the public IP address or DNS name of your server:
http://YOUR_EC2_PUBLIC_IP
For AWS EC2, allow inbound TCP port 80 in the instance security group.
Restrict SSH access to trusted IP addresses.
API Endpoints
The Nginx gateway routes requests to the relevant service.

  Method   Endpoint             Purpose
  POST   /auth/register     Register a user
POST   /auth/login        Log in
GET    /auth/profile      Get the logged-in user's profile
POST   /auth/logout       Log out
POST   /college/predict   Predict eligible colleges
Test the college prediction API
Run this from the EC2 host:
curl -i -X POST http://localhost/college/predict \
  -H "Content-Type: application/json" \
  -d '{"board":90,"jee":300,"bits":290,"srm":150,"vit":90}'
A successful response includes a completion message, calculated average,
and list of eligible colleges. Exact eligibility depends on the rules
implemented in services/college/index.php.
Check MySQL data
docker compose exec mysql-db sh
Inside the container:
mysql -u root -p
Then:
USE college_db;
SHOW TABLES;
SELECT id, username, created_at FROM users;
Useful Docker Commands
# List running containers
docker compose ps

# Follow all service logs
docker compose logs -f

# Restart services
docker compose restart

# Stop and remove containers and network
docker compose down

# Rebuild and start
docker compose up -d --build

# Open a shell in a service
docker compose exec auth-service bash
To remove the database volume as well (this permanently deletes its
stored data):
docker compose down -v
Warning: Do not use docker compose down -v unless you
intentionally want to delete the persisted MySQL data.
Configuration and Security Notes
- Store secrets in .env, and ensure .env is listed in
  .gitignore.
- Commit .env.example with placeholder values only.
- Do not publish database passwords, access keys, tokens, or private
  keys.
- Use HTTPS and secure cookie settings before exposing the application
  for production use.
- Use strong, unique passwords and restrict cloud security-group
  access.
- Changing DB_PASSWORD in .env does not automatically change the
  password inside an already initialized MySQL data volume. Update the
  database user password separately if required.
Future Improvements
- CI/CD pipeline using GitHub Actions
- Build and publish images to Docker Hub or Amazon ECR
- HTTPS with TLS certificates
- Health checks and improved service readiness handling
- Centralized logging and monitoring
- Kubernetes deployment
Author
Om Kute

GitHub: Om-Kute
License
Add a license file if you intend to distribute or reuse this project
publicly. 
