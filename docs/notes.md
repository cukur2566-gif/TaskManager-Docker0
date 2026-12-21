\# Project Notes



\## 1. Biggest Docker Challenge



One of the main challenges during this project was configuring communication between the Laravel application and the Go backend inside Docker Compose.



The Laravel application runs in a separate container, so using `localhost` to access the Go backend would refer to the Laravel container itself rather than the Go container.



\*\*Solution:\*\*



I configured the Go API URL as:



`http://go-backend:8080`



This uses the Docker Compose service name to allow communication between containers.



I also configured a health check for the Go backend and used `depends\_on` with `service\_healthy` so Laravel waits until the Go service is healthy.



\## 2. Most Important Git and GitHub Lesson



The most important lesson I learned was how to use Git to track project changes and GitHub to publish and manage the project.



I learned how to:



\- Initialize a Git repository.

\- Create and switch to the `main` branch.

\- Use `.gitignore` to exclude sensitive and generated files.

\- Create meaningful commits.

\- Connect a local repository to GitHub.

\- Push commits to a remote repository.



I also learned that files such as `.env` and local database files should not be uploaded to a public repository.


## 3. Assignment 3 - VPS Deployment Experience

### Challenge 1: AWS Account Access

I initially experienced difficulty signing in to the AWS Console.

Solution:

I accessed the existing AWS environment through the associated AWS profile and successfully opened the AWS Management Console.

### Challenge 2: Limited VPS Resources

The EC2 instance had approximately 2 GB of RAM and no swap space.

Solution:

I configured a 2 GB swap file to provide additional virtual memory during Docker image builds.

### Challenge 3: Slow Docker Build

The Laravel Docker build appeared to stop while installing and compiling PHP extensions.

Solution:

I used the detailed Docker build output:

```bash
sudo docker compose --progress plain build
```

Docker reused cached build layers, and both images were built successfully.

### Challenge 4: Laravel Database Migration Failure

The Laravel container repeatedly restarted because a migration attempted to modify the tasks table before it existed.

The migration responsible for creating the tasks table incorrectly contained the same logic as the migration that added the go_task_id column.

Solution:

I corrected the first migration to create the tasks table with the required columns.

I rebuilt only the Laravel image and restarted its container without deleting the SQLite database volume.

Both task-related migrations then completed successfully.

### Challenge 5: Public Access Timeout

Laravel returned HTTP 200 inside the VPS, but the application could not initially be accessed from the public IP address.

Solution:

I inspected the AWS Security Group and discovered that the required inbound rule for port 8000 was missing.

After correcting the inbound Custom TCP rule to port 8000, the application became accessible through the public IPv4 address.

### Challenge 6: Deployment Configuration

The original Docker Compose configuration used local development settings.

Solution:

I configured APP_ENV as production, disabled APP_DEBUG, and updated APP_URL to the VPS public address.

I also restricted the Go backend host port to localhost while maintaining internal Docker network communication.

### Deployment Results

- Git and Docker were installed successfully.
- The GitHub repository was cloned onto the VPS.
- Laravel and Go Docker images were built successfully.
- Both containers were started successfully.
- The Go health endpoint returned HTTP 200.
- The Go tasks endpoint returned HTTP 200.
- Laravel database migrations completed successfully.
- The application was accessed through the public IP address.
- Task creation and display were verified through the browser.

### Final Deployment URL

http://13.48.123.130:8000

