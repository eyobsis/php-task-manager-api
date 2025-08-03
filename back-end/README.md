# Task Manager API & Frontend

This is a full-stack task management application featuring a vanilla PHP backend and a React/TypeScript frontend. The entire application is containerized using Docker for consistent and easy setup.

## Features

-   **User Authentication**: Secure user registration and session-based login.
-   **Per-User Task Management**: Users can only create, view, update, and delete their own tasks.
-   **RESTful API**: A clean and predictable API for managing resources.
-   **Dockerized Environment**: Includes a multi-container setup with Docker Compose for the backend (PHP/Apache) and frontend (Vite).
-   **Modern Frontend**: Built with React, TypeScript, and Tailwind CSS.

## Tech Stack

-   **Backend**: PHP 8.2, PDO, SQLite
-   **Frontend**: React, TypeScript, Vite, Tailwind CSS
-   **Web Server**: Apache (running in a Docker container)
-   **Containerization**: Docker & Docker Compose

## Project Structure

```
.
├── back-end/         # PHP backend source code
│   ├── controllers/
│   ├── models/
│   ├── routes/
│   ├── .htaccess
│   ├── db.php
│   └── index.php
├── frontend/         # React frontend source code
│   ├── public/
│   └── src/
├── .gitignore
├── docker-compose.yml
├── Dockerfile.apache
└── README.md
```

## Prerequisites

-   [Docker](https://www.docker.com/get-started)
-   [Docker Compose](https://docs.docker.com/compose/install/)

## Getting Started (Docker - Recommended)

This is the simplest and most reliable way to run the full application.

1.  **Clone the repository:**
    ```bash
    git clone <your-repo-url>
    cd task-manager-api
    ```

2.  **Build and Run the Containers:**
    Run the following command from the root of the project:
    ```bash
    docker-compose up --build -d
    ```
    This command will:
    -   Build the custom Apache/PHP image for the backend.
    -   Build the Vite/Node image for the frontend.
    -   Start both services.

3.  **Access the Application:**
    -   **Frontend**: [http://localhost:5173](http://localhost:5173)
    -   **Backend API**: [http://localhost:8000](http://localhost:8000)

## API Endpoints

The base URL for the API is `http://localhost:8000`.

### Authentication

| Method | Endpoint    | Description                                                              |
| :----- | :---------- | :----------------------------------------------------------------------- |
| `POST` | `/register` | Registers a new user. Body: `{ "username": "...", "email": "...", "password": "..." }` |
| `POST` | `/login`    | Logs in a user. Body: `{ "email": "...", "password": "..." }`            |
| `POST` | `/logout`   | Logs out the current user.                                               |
| `GET`  | `/me`       | Returns the currently authenticated user's details.                      |

### Tasks

All task endpoints require the user to be authenticated (a session cookie is set upon login).

| Method   | Endpoint      | Description                                                              |
| :------- | :------------ | :----------------------------------------------------------------------- |
| `GET`    | `/tasks`      | Get all tasks for the logged-in user.                                    |
| `POST`   | `/tasks`      | Create a new task. Body: `{ "title": "...", "description": "..." }`      |
| `PUT`    | `/tasks/{id}` | Update a task. Body: `{ "title": "...", "status": "..." }`               |
| `DELETE` | `/tasks/{id}` | Delete a specific task.                                                  |

## Production Readiness

The application has been configured with production best practices in mind:

-   **Error Handling**: The PHP backend has a global error handler in `index.php` that catches all errors and exceptions, preventing stack traces from being exposed to the user. It returns a generic JSON error message.
-   **Security**: The backend uses PDO with prepared statements to prevent SQL injection vulnerabilities.
-   **Containerization**: The Docker setup ensures a consistent and isolated environment, which is crucial for production deployment. The Apache server is more robust for production use than the PHP built-in server.
-   **Frontend Build**: The frontend code is set up to be built for production, which optimizes and minifies the assets for faster loading.

### Creating a Production Frontend Build

To deploy the frontend, you should use its optimized production build.

1.  **Navigate to the frontend directory:**
    ```bash
    cd frontend
    ```

2.  **Run the build command:**
    ```bash
    bun run build
    ```
    This will create a `dist` directory containing the optimized static HTML, CSS, and JavaScript files. For a real production deployment, you would configure a web server (like Nginx or Apache) to serve the files from this `dist` directory.
-H "Content-Type: application/json" \
-d '{"title": "Learn PHP", "description": "Write pure PHP", "status": "pending"}'

# Get All Tasks
curl http://localhost:8000/tasks

# Get Task by ID
curl http://localhost:8000/tasks/1

# Update Task
curl -X PUT http://localhost:8000/tasks/1 \
-H "Content-Type: application/json" \
-d '{"title": "Updated Title", "description": "Now in progress", "status": "in-progress"}'

# Filter by Status
curl http://localhost:8000/tasks?status=completed
```
# Get All Tasks
curl http://localhost:8000/tasks

# Get Task by ID
curl http://localhost:8000/tasks/1

# Update Task
curl -X PUT http://localhost:8000/tasks/1 \
-H "Content-Type: application/json" \
-d '{"title": "Updated Title", "description": "Now in progress", "status": "in-progress"}'

# Filter by Status
curl http://localhost:8000/tasks?status=completed
```

## License
MIT
