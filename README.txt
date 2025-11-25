# Course Platform Setup Guide

This guide will walk you through setting up the Course Platform project on your local Windows computer using XAMPP.

---

## Prerequisites

- **XAMPP**: Download and install XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org).
- **Web Browser**: Any modern browser (e.g., Chrome, Firefox, Edge).
- **Text Editor**: Visual Studio Code or any code editor of your choice.

---

## Step 1: Start XAMPP

1. Open the XAMPP Control Panel.
2. Start the **Apache** and **MySQL** modules.

---

## Step 2: Set Up the Database

1. Open your browser and go to [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
2. Create a new database:
   - Click on the **Databases** tab.
   - Enter `CoursePlatform` as the database name.
   - Select **utf8mb4_general_ci** as the collation.
   - Click **Create**.
3. Import the database schema:
   - Select the `courseplatform` database from the left sidebar.
   - Click on the **Import** tab.
   - Click **Choose File** and select the `course_platform.sql` file from the project directory.
   - Click **Go** to import the database.

---

## Step 3: Configure the Project

1. Copy the project files to the XAMPP `htdocs` directory:
   - Navigate to your XAMPP installation directory (e.g., `C:\xampp\htdocs`).
   - Copy the entire `courseplatform` folder into the `htdocs` directory.


---

## Step 4: Run the Project

1. Open your browser and go to [http://localhost/courseplatform](http://localhost/courseplatform).
2. You should see the **Course Platform Dashboard**.

---

## Step 5: Using the Dashboard

The dashboard is divided into four sections:

1. **Create**: Add new students, instructors, and courses.
2. **Read**: View all students, instructors, and courses.
3. **Update**: Modify existing student, instructor, or course details.
4. **Delete**: Remove students, instructors, or courses.

---

Enjoy building and exploring the Course Platform!