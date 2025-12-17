# 🎓 Hedynesia Edu - Advanced Learning Management System

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php)

## 📖 Introduction

**Hedynesia Edu** is a robust, state-of-the-art Learning Management System (LMS) designed to bridge the gap between traditional education and digital innovation. Built with the powerful **Laravel** framework and styled with **TailwindCSS**, this platform offers a seamless, secure, and engaging educational experience for administrators, teachers, and students alike.

Whether it's managing complex exam schedules, delivering study materials, or tracking student performance, Hedynesia Edu provides the tools needed to elevate the educational standard.

---

## 🎯 Product Goals & Achievement Targets

### Our Vision

To empower educational institutions with a reliable, scalable, and intuitive digital platform that minimizes administrative overhead and maximizes learning outcomes.

### Key Targets

- **Zero-Latency Assessment**: Provide a real-time responsive interface for simultaneous high-volume exam taking.
- **Intuitive UX**: Achieve a learning curve of less than 10 minutes for new teachers and students.
- **Data-Driven Insights**: Deliver instant, actionable grading analytics to educators.
- **Role-Based Security**: Ensure 100% data isolation and integrity between Admin, Teacher, and Student roles.

---

## 🚀 Key Features

### 👨‍💼 For Administrators

- **Teacher Management**: Complete lifecycle management (Onboard, Edit, Remove) for teaching staff.
- **System Oversight**: centralized control over user access and system configurations.
- **Profile Management**: Secure password resets and profile updates.

### 👩‍🏫 For Teachers

- **Classroom & Study Management**: Create dynamic classrooms and upload rich study materials.
- **Advanced Question Bank**:
  - Support for various question types.
  - Organization via Question Groups.
  - Bulk import/export capabilities.
- **Exam Orchestration**:
  - Create and schedule exams.
  - Real-time monitoring of student progress.
  - Automated grading and reporting.
- **Student Administration**: Manage student rosters and assign them to specific classrooms.

### 👨‍🎓 For Students

- **Interactive Exam Interface**: A clean, distraction-free environment for taking timed tests.
- **Instant Feedback**: View scores and performance breakdowns immediately after submission (if configured).
- **Study Resources**: Access subject materials and classroom resources 24/7.
- **Performance History**: Track academic progress over time.

---

## 🛠 Technology Stack

This project leverages a modern, performance-oriented stack:

- **Backend**: Laravel 10 (PHP Framework)
- **Frontend**: Blade Templates + TailwindCSS + Flowbite + SweetAlert
- **Database**: MySQL
- **Build Tool**: Vite
- **Dependencies**:
  - `maatwebsite/excel` (Data Export)
  - `laravel/sanctum` (API Security)
  - `spatie/laravel-ignition` (Error Handling)

---

## 💻 Installation & Setup Guide

Follow these steps to set up the project locally.

### Prerequisites

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL

### Step-by-Step

1. **Clone the Repository**

    ```bash
    git clone https://github.com/yourusername/hedynesia-edu.git
    cd hedynesia-edu-master
    ```

2. **Install PHP Dependencies**

    ```bash
    composer install
    ```

3. **Environment Setup**
    Duplicate the example environment file and configure your database credentials.

    ```bash
    cp .env.example .env
    ```

    *Edit `.env` file and set `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.*

4. **Generate Application Key**

    ```bash
    php artisan key:generate
    ```

5. **Run Migrations & Seeders**
    Set up the database structure.

    ```bash
    php artisan migrate --seed
    ```

6. **Install & Compile Frontend Assets**

    ```bash
    npm install
    npm run dev
    ```

7. **Serve the Application**

    ```bash
    php artisan serve
    ```

    Access the application at `http://127.0.0.1:8000`.

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
