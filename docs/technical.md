# Technical Documentation

## 1. Application Features

The application currently provides the following features.

### Authentication and User Management

- User sign-in and sign-out.
- 
- Notification management.

### Host Management

- Add Hosts
- Enable / Disable Host
- Edit details
- Delete Host

### API service management

- Add API service
- Enable / Disable service 
- Edit API service
- Delete API service

### Reporting and Administration

- Dashboard statistics and activity charts based on database records.
- History page to monitor API services over time.

> **Current limitation:** The system does not support the HTTP method POST.


## 2. Project Structure

The application follows this general PHP project structure:

```text
api_monitor/
├── cmd/
├── config/
│   ├── .env
│   └── .env-example
├── database/
│   ├── migrations/
│   ├── seeders/
│   ├── migrate.php
│   └── seed.php
├── docs/
├── libs/
├── logs/
├── public/
|   ├── ajax/ 
│   ├── index.php
│   ├── .htaccess
│   └── assets/
├── src/
|   ├── Checkers/
│   ├── Controllers/
│   ├── Core/
│   ├── Middlewares/
│   ├── Models/
|   ├── Routes/
│   └── Services/
├── templates/
│   ├── includes/
│   ├── auth/
│   └── ...
├── tests/
│   └── run.php
└── docs/
    └── README.md
```