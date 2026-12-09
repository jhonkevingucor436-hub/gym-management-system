# 🏋️ Gym Management System

\<p align="center">
&#x20; \*\*A Laravel-Based Gym Management System\*\*
\</p>

\<p align="center">
&#x20; A web-based application designed to simplify and organize gym operations, including member management, memberships, attendance, payments, and reports.
\</p>

---

## 📌 About the Project

The **Gym Management System** is a web-based application developed using Laravel. It helps manage daily gym operations through an organized and user-friendly interface.

The system provides tools for managing gym members, membership plans, attendance records, payments, and reports in one centralized platform.

## ✨ System Features

- **Dashboard** – Overview of the gym management system.
- **Member Management** – Add, view, edit, and manage gym members.
- **Membership Plans** – Manage available membership plans and their details.
- **Membership Management** – Assign membership plans and monitor expiration dates.
- **Attendance Management** – Record and manage member attendance.
- **Payment Management** – Record and manage member payments.
- **Reports & Analytics** – View organized reports and gym-related information.

## 🛠️ Technologies Used

| Technology         | Purpose                       |
| ------------------ | ----------------------------- |
| Laravel 12         | Backend Framework             |
| PHP 8.3            | Programming Language          |
| MySQL              | Database                      |
| HTML               | Web Structure                 |
| CSS                | Styling                       |
| JavaScript         | Frontend Functionality        |
| XAMPP              | Local Development Environment |
| Visual Studio Code | Code Editor                   |

## 💻 Installation Guide

Follow these steps to run the project locally.

### Prerequisites

- PHP 8.3 or higher
- Composer
- MySQL
- XAMPP
- Node.js and NPM

### Step 1: Clone the Repository

```bash
git clone https://github.com/jhonkevingucor436-hub/gym-management-system.git
```

### Step 2: Open the Project Folder

```bash
cd gym-management-system
```

### Step 3: Install Dependencies

```bash
composer install
```

### Step 4: Create Environment File

```bash
cp .env.example .env
```

For Windows, you may also copy `.env.example` and rename the copy to `.env`.

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

### Step 6: Configure the Database

Create a MySQL database named:

```text
gym_management_system
```

Update your `.env` file with your local database credentials.

### Step 7: Run Migrations

```bash
php artisan migrate
```

### Step 8: Install Frontend Dependencies

```bash
npm install
npm run build
```

### Step 9: Start the Development Server

```bash
php artisan serve
```

Open your browser and visit:

```text
http://127.0.0.1:8000
```

## 📂 Project Repository

GitHub Repository:

[https://github.com/jhonkevingucor436-hub/gym-management-system](https://github.com/jhonkevingucor436-hub/gym-management-system)

## 👨‍💻 Developer

**Jhon Kevin A. Gucor**

Bachelor of Science in Information Technology (BSIT)

## 📄 License

This project is developed as an academic project.

---

\<p align="center">   \*\*Gym Management System\*\*   \<br>   Built with Laravel and MySQL. \</p>
