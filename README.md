**Project Overview**

The School Organization Events Management System is a web-based application developed using Laravel, PHP, and MySQL. It aims to help school organizations efficiently manage their members, events, attendance records, and other organizational activities.

The system provides a centralized platform where authorized users can manage information, monitor event participation, maintain organized records, and generate and print out report/s.

School Org Events Information Management System

**Setup Steps**

Follow these steps to run the project locally:

1. Install PHP dependencies:
   bash: - composer install

2. Create the environment file:
   bash: - cp .env.example .env

3. Generate the application key:
   bash: - php artisan key:generate
   
4. Configure your database in the `.env` file (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), then run migrations and seeders:
   bash: cp .env.example .env -> php artisan migrate --seed

5. Install frontend dependencies:
   bash: - npm install

6. Compile frontend assets:
   bash: - npm run dev

7. Start the local development server (in a separate terminal):
   bash: php artisan serve

**ERD and screenshots link:**
(https://drive.google.com/drive/folders/1jKii1zF3agrntGkRi3Ay9mxQP-TmZw5T?usp=sharing)

**ACCOUNTS:**

email: admin@example.com
password: password

--------------------------------

**Course / Section:** IT 110 - AIGO1

**Instructor:** Dexter Romaguera

**Academic Year:** 2026-2027

**Developers/Group Members:**

1. Member 1: Kyle Perry A. Tiempo – Dashboard and System Integration
2. Member 2: Kathleen Grace Canono– Member and Event Management
3. Member 3: John Matthew S. Golgat – Attendance Management
4. Member 4: Daphnie Thalia Naranjo – Reports Module
5. Member 5 Name:  Herly Heart Galola – Evaluation Management 
