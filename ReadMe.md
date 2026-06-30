
# GeoAttendance API

A modular RESTful API built with Laravel for GPS-based workforce attendance tracking using secure token-based authentication.

This project is being developed as a production-style backend application while applying Clean Architecture principles, a Modular Monolith design, and Laravel best practices.

---

## 🚀 Tech Stack

- Laravel 12
- PHP 8+
- MySQL
- Laravel Sanctum
- REST API
- Modular Monolith Architecture

---

## 📁 Project Structure

The project is organized into business modules to keep the codebase maintainable and scalable.

```
Modules/
├── Auth/
├── Attendance/
├── User/
├── Admin/
├── Analytics/
├── Audit/
└── Location/
```

Each module follows the same layered architecture:

```
Module
├── Application
│   ├── Actions
│   ├── DTOs
│   └── Services
│
├── Domain
│
├── Infrastructure
│
├── Presentation
│   ├── Controllers
│   ├── Requests
│   └── Resources
│
├── Database
├── Providers
└── Routes
```

---

## ✨ Current Features

### Authentication

- Secure login using Laravel Sanctum
- Logout
- Get authenticated user
- Token-based authentication

### Attendance

- Employee Check-In
- Employee Check-Out
- GPS location capture
- Server-generated timestamps
- One active attendance session per employee
- Prevent multiple check-ins before checkout

---

## 📌 Business Rules

- Users authenticate using Laravel Sanctum.
- Every attendance record belongs to the authenticated user.
- The mobile application sends only:
  - Latitude
  - Longitude
- The backend automatically determines:
  - Authenticated user
  - Check-in time
  - Check-out time
- A user cannot create another check-in until checking out from the current attendance session.

---

## 🔗 API Endpoints

### Authentication

| Method | Endpoint |
|---------|----------|
| POST | `/api/v1/auth/login` |
| POST | `/api/v1/auth/logout` |
| GET | `/api/v1/auth/me` |

### Attendance

| Method | Endpoint |
|---------|----------|
| POST | `/api/v1/attendance/check-in` |
| POST | `/api/v1/attendance/check-out` |

---

## 📱 Attendance Flow

```text
User Login
     │
     ▼
Receive Access Token
     │
     ▼
User Check-In
(latitude & longitude)
     │
     ▼
Attendance Session Starts
     │
     ▼
User Check-Out
(latitude & longitude)
     │
     ▼
Attendance Session Ends
```

---

## 🔐 Authentication

All protected endpoints require a Bearer Token.

Example:

```
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

## 📍 Example Check-In Request

```
POST /api/v1/attendance/check-in
```

Request Body

```json
{
    "latitude": 31.200092,
    "longitude": 29.918739
}
```

The backend automatically:

- Identifies the authenticated user.
- Records the server timestamp.
- Stores the GPS coordinates.
- Creates a new attendance session.

---

## 🏗️ Architecture

This project follows:

- Modular Monolith Architecture
- Clean Layered Architecture
- Service Layer Pattern
- Action Pattern
- DTO Pattern
- Request Validation
- RESTful API Design
- Separation of Concerns

---

## 🚧 Roadmap

Planned features:

- Employee Management
- Attendance History
- Attendance Reports
- Dashboard & Analytics
- Geofencing
- Shift Management
- Factory & Department Management
- Mobile Application Integration
- Admin Dashboard

---

## 📚 Purpose

The goal of this project is to build a production-style backend for a GPS-based attendance system while practicing scalable architecture, clean code, and modern Laravel development.

---

## 📄 License

This project is licensed under the MIT License.
