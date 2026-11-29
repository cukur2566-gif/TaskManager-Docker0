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




