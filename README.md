\# TaskManager Docker



A Dockerized Task Management System built with \*\*Laravel, Livewire, and Go\*\*.



The project provides a task management interface using Laravel and Livewire, with a separate Go backend API. Docker Compose manages both services and their communication.



\## Technologies



\- Laravel

\- Livewire

\- PHP 8.3

\- Go

\- Docker

\- Docker Compose

\- SQLite

\- Node.js



\## Project Structure



```text

TaskManager-Docker/

├── src/

│   ├── go-backend/

│   └── laravel-app/

├── Dockerfile

├── docker-compose.yml

├── .dockerignore

├── .gitignore

├── README.md

└── docs/

&#x20;   ├── notes.md

&#x20;   └── screenshots/

```



\## Requirements



\- Docker Desktop

\- Docker Compose



\## Run the Project



Clone the repository:



```bash

git clone https://github.com/cukur2566-gif/TaskManager-Docker0.git

cd TaskManager-Docker0

```



Build and start the containers:



```bash

docker compose up -d --build

```



Check the running containers:



```bash

docker compose ps

```



\## Access the Application



\- \*\*Task Manager UI:\*\* http://localhost:8000

\- \*\*Go API:\*\* http://localhost:8080/tasks

\- \*\*Go Health Check:\*\* http://localhost:8080/health



\## Useful Docker Commands



Stop the containers:



```bash

docker compose stop

```



Stop and remove the containers:



```bash

docker compose down

```



View service logs:



```bash

docker compose logs -f

```



Rebuild and restart:



```bash

docker compose up -d --build

```



To remove containers and the persistent database volume:



```bash

docker compose down -v

```



\*\*Warning:\*\* The `-v` option deletes the `laravel\_data` volume and its stored SQLite database.



\## Configuration



The application is configured through Docker Compose environment variables.



| Variable | Description |

|---|---|

| `APP\_URL` | Laravel application URL |

| `DB\_CONNECTION` | Database driver |

| `DB\_DATABASE` | SQLite database path inside the container |

| `GO\_API\_URL` | Internal Go API address |

| `SESSION\_DRIVER` | Laravel session storage |

| `CACHE\_STORE` | Laravel cache storage |



\## Architecture



The project runs two independent services:



1\. \*\*Laravel Service:\*\* Provides the web interface and communicates with the Go API.

2\. \*\*Go Backend:\*\* Provides task-related API endpoints and a health check endpoint.



Docker Compose connects both services through an internal Docker network.


## Automation Scripts (Windows)

The project includes Windows Batch scripts to simplify Docker operations and application testing.

Run the following commands from the project root directory:

| Command | Description |
| --- | --- |
| `scripts\build.bat` | Build Docker images |
| `scripts\start.bat` | Start application containers |
| `scripts\stop.bat` | Stop application containers |
| `scripts\status.bat` | Display container status |
| `scripts\test.bat` | Run application smoke tests |

### Quick Start

```cmd
scripts\build.bat
scripts\start.bat
scripts\status.bat
scripts\test.bat
```

### Stop the Application

```cmd
scripts\stop.bat
```

The smoke tests verify:

- Go Backend health endpoint.
- Go Tasks API availability.
- Laravel web application availability.

All five scripts have been tested successfully on Windows.





## Assignment 3 - VPS Deployment

The Task Manager application was deployed on an AWS EC2 VPS using Docker and Docker Compose.

### VPS Specifications

| Item | Details |
|---|---|
| Provider | Amazon Web Services (AWS) |
| Service | Amazon EC2 |
| Plan | AWS Free Plan with credits |
| Region | Europe (Stockholm) |
| Instance Type | t3.small |
| Operating System | Ubuntu 24.04 LTS |
| CPU | 2 vCPUs |
| RAM | 2 GB |
| Storage | 20 GB gp3 |
| Swap | 2 GB |
| Web Port | 8000 |

### 1. Install Git and Docker

```bash
sudo apt update
sudo apt install -y git ca-certificates curl

sudo install -m 0755 -d /etc/apt/keyrings

sudo curl -fsSL https://download.docker.com/linux/ubuntu/gpg \
  -o /etc/apt/keyrings/docker.asc

sudo chmod a+r /etc/apt/keyrings/docker.asc

echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "$VERSION_CODENAME") stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

sudo apt update

sudo apt install -y docker-ce docker-ce-cli containerd.io \
  docker-buildx-plugin docker-compose-plugin
```

Verify the installation:

```bash
git --version
sudo docker --version
sudo docker compose version
sudo docker run --rm hello-world
```

### 2. Clone the Repository

```bash
git clone https://github.com/cukur2566-gif/TaskManager-Docker0.git
cd TaskManager-Docker0
```

### 3. Configure Production Environment

Configure the following values in docker-compose.yml:

- APP_ENV: production
- APP_DEBUG: false
- APP_URL: http://13.48.123.130:8000
- GO_API_URL: http://go-backend:8080

Replace APP_URL with the current public IP when deploying to another VPS.

Laravel is exposed on port 8000. The Go API is bound to localhost on port 8080.

### 4. Build and Run Docker Containers

```bash
sudo docker compose config --quiet
sudo docker compose build
sudo docker compose up -d --wait
sudo docker compose ps -a
```

### 5. Configure AWS Security Group

Allow inbound Custom TCP traffic on port 8000 from 0.0.0.0/0.

Restrict SSH access to authorized connection sources.

The Go API port 8080 does not need to be publicly accessible.

### 6. Verify the Deployment

Run the following commands on the VPS:

```bash
curl -I http://127.0.0.1:8000
curl -i http://127.0.0.1:8080/health
curl -i http://127.0.0.1:8080/tasks
sudo docker compose exec laravel php artisan migrate:status
```

### Production URL

http://13.48.123.130:8000

The Laravel application is publicly accessible through the AWS EC2 public IPv4 address.

This deployment is intended for academic demonstration and uses HTTP and the Laravel development server. It is not a hardened production environment.

### Deployment Evidence

Assignment 3 screenshots will be organized in:

`docs/screenshots/assignment3/`

Deployment challenges and solutions are documented in:

`docs/notes.md`

