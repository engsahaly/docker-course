# Docker Course Files and Practical Examples

<img src="https://img-c.udemycdn.com/course/750x422/7514965_3971.jpg">

**Created By:** Mahmoud Anwar  
**Email:** Engsahaly@gmail.com

This repository contains all the source code, Dockerfiles, Docker Compose configurations, and practical examples used throughout my Docker course on Udemy.

The course covers Docker fundamentals, working with containers and images, persistent storage, networking, Docker Compose, environment variables, multi-stage builds, and running multiple services together.

## Requirements

To follow along with the course, you need:

- Docker Desktop (Windows / macOS)
- Docker Engine and Docker Compose (Linux)
- A code editor such as Visual Studio Code

## Getting Started

Clone this repository to your local machine.

```bash
git clone https://github.com/engsahaly/docker-course.git
```

Navigate to the project directory.

```bash
cd docker-course
```

## Running the Example

Depending on the example, you can build and run Docker images using:

```bash
docker build -t my-app .
docker run -p 8080:80 my-app
```

For Docker Compose, simply run:

```bash
docker compose up -d
```

To stop and remove the running containers:

```bash
docker compose down
```

## Laravel Sail

The final section of the course demonstrates how to work with Docker in Laravel projects using Laravel Sail.

Please refer to the corresponding course lectures for the installation and configuration examples.
