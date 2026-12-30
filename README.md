School Organization Events Management System

Project Overview

The School Organization Events Management System is a web-based application developed using Laravel, PHP, and MySQL. It aims to help school organizations efficiently manage their members, events, attendance records, and other organizational activities.

The system provides a centralized platform where authorized users can manage information, monitor event participation, and maintain organized records.

Objectives

The main objectives of this project are to:

- Simplify the management of school organization members.
- Organize and manage school events.
- Record and monitor member attendance.
- Manage event evaluations.
- Provide organized and accessible information through a centralized database.
- Reduce manual record-keeping and improve data accuracy.

Technologies Used

Technology| Purpose
Laravel| PHP web application framework
PHP| Backend programming language
MySQL| Database management system
HTML| Webpage structure
CSS| Webpage styling
JavaScript| Interactive functionality
Blade| Laravel templating engine
Git and GitHub| Version control and collaboration
Bootstrap / Tailwind CSS| User interface styling, depending on project setup

System Modules and Member Responsibilities

The project is divided among five members to support collaborative development.

Member 1 – Dashboard and System Integration

- Develops the main dashboard.
- Integrates the different system modules.
- Maintains the shared navigation and layout.
- Coordinates the integration of members' contributions.

Member 2 – Member and Event Management

- Manages organization member records.
- Manages school event information.
- Implements CRUD operations for Members and Events.
- Maintains the corresponding database relationships.

Member 3 – Attendance Management

- Records member attendance during school events.
- Displays attendance records.
- Updates existing attendance information.
- Deletes attendance records according to user permissions.
- Implements attendance validation and search functionality.

Member 4 – Evaluation Management

- Manages event evaluation records.
- Records and updates evaluation information.
- Displays evaluation results.
- Implements evaluation-related functionalities.

Member 5 – Authentication and User Management

- Implements user authentication.
- Manages user accounts.
- Handles Admin and Staff roles.
- Implements access restrictions and authorization.

Main Features

1. Dashboard

Provides an overview of the system and access to its different modules.

2. Member Management

Allows authorized users to add, view, update, and delete organization member information.

3. Event Management

Allows users to manage school organization events and their corresponding information.

4. Attendance Management

Allows authorized users to:

- Add attendance records.
- View attendance records.
- Edit attendance information.
- Delete attendance records according to permissions.
- Search attendance information.
- Select existing members and events through dropdown menus.

Attendance statuses include:

- Present
- Absent
- Late

5. Evaluation Management

Provides functionality for recording, viewing, and managing event evaluations.

6. Authentication and User Management

Provides login functionality and role-based access to authorized system features.

Database Design

The system uses a relational database based on the project's Entity Relationship Diagram (ERD).

The Attendance table contains the following fields:

Field| Description
attd_ID| Primary Key
member_ID| Foreign Key referencing Members
event_ID| Foreign Key referencing Events
attd_date| Attendance date
attd_status| Attendance status

Attendance Relationships

- One Member can have multiple Attendance records.
- One Event can have multiple Attendance records.
- Each Attendance record belongs to one Member.
- Each Attendance record belongs to one Event.

These relationships are implemented using Laravel Eloquent relationships and database foreign keys.

System Requirements

Before installing the project, make sure you have:

- PHP (compatible with your Laravel version)
- Composer
- MySQL
- Node.js and npm
- Git
- A local development environment such as XAMPP or Laragon

Installation Guide

Step 1: Clone the Repository

git clone [YOUR_GITHUB_REPOSITORY_URL]

Step 2: Enter the Project Directory

cd [PROJECT_FOLDER_NAME]

Step 3: Install PHP Dependencies

composer install

Step 4: Install Frontend Dependencies

npm install

Step 5: Create the Environment File

cp .env.example .env

For Windows, you can also copy ".env.example" manually and rename the copy to ".env".

Step 6: Generate the Application Key

php artisan key:generate

Step 7: Configure the Database

Open the ".env" file and update the database settings:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=school_org_events
DB_USERNAME=root
DB_PASSWORD=

Create the corresponding database in MySQL before proceeding.

Step 8: Run Database Migrations

php artisan migrate

Step 9: Run Database Seeders

php artisan db:seed

Seeders should be configured by the group integrator and executed in the correct dependency order.

Step 10: Start the Development Server

php artisan serve

Step 11: Start the Frontend Development Server

npm run dev

Open the application in your browser:

http://127.0.0.1:8000

Project Structure

SchoolOrgEvents/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AttendanceController.php
│   │       └── OtherControllers.php
│   │
│   └── Models/
│       ├── Attendance.php
│       └── OtherModels.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── resources/
│   └── views/
│       ├── attendances/
│       ├── evaluations/
│       ├── layouts/
│       └── OtherModuleViews/
│
├── routes/
│   └── web.php
│
├── public/
├── storage/
├── tests/
├── .env.example
├── composer.json
├── package.json
└── README.md

Note: The structure above is a simplified overview. Actual filenames may differ depending on the completed modules.

Version Control and Collaboration

Git and GitHub are used to manage project development among the five members.

Each member works on an assigned development branch to minimize conflicts.

Suggested branch names:

dev-member1
dev-member2
dev-member3
dev-member4
dev-member5

Development workflow:

1. Pull the latest development branch.
2. Work on the assigned module.
3. Commit completed changes.
4. Push changes to the assigned branch.
5. Create a Pull Request.
6. Review and integrate changes into the shared development branch.

Shared files, such as "routes/web.php", "DatabaseSeeder.php", and the navigation layout, should be coordinated through the designated integrator.

Expected Outcome

After successful implementation, the system should provide an organized platform for managing school organization activities, including member information, events, attendance, evaluations, and user accounts.

The project demonstrates the application of Laravel development, relational database design, CRUD operations, authentication, validation, and collaborative software development.

Course / Section: IT 110 - AIGO1

Instructor: Dexter Romaguera

Academic Year: 2026-2027

Developers/Group Members:

1. Member 1: Kyle Perry A. Tiempo – Dashboard and System Integration
2. Member 2: Kathleen Grace Canono– Member and Event Management
3. Member 3: John Matthew S. Golgat – Attendance Management
4. Member 4: Herly Heart Galola – Evaluation Management
5. Member 5 Name: Daphnie Thalia Naranjo – Authentication and User Management

---

School Organization Events Management System

An organized approach to managing school organization activities.
