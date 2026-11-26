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

