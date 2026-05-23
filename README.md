# 🎓 Centralized College Database Management System

A full-stack **College Database Management System** developed using **PHP, MySQL, HTML, and CSS**.  
This project centralizes the management of students, faculty, courses, attendance, marks, and academic performance through an easy-to-use web interface.

The system demonstrates core **Database Management System (DBMS)** concepts with real-world implementation.

---

## 🚀 Features

### Student Management
- Add new students
- View all students
- Search students dynamically
- Department-wise student records

### Course Management
- View courses
- Faculty-course mapping
- Department-course relationships

### Enrollment System
- Enroll students into courses
- Prevent duplicate enrollments using UNIQUE constraints

### Marks Management
- Add student marks
- Edit marks
- View:
  - Average marks
  - Maximum marks
  - Top-performing students

### Attendance Management
- Track attendance percentage
- Auto-generate warnings for low attendance

### Trigger Functionality
A MySQL trigger automatically inserts records into a warning table whenever attendance falls below 75%.

### Performance Dashboard
SQL View-based analytics dashboard displaying:
- Average marks
- Attendance percentage
- Student performance ranking

---

## 🛠️ Tech Stack

| Technology | Purpose |
|------------|---------|
| PHP | Backend Development |
| MySQL | Database Management |
| HTML5 | Structure |
| CSS3 | Styling |
| XAMPP | Local Server Environment |
| phpMyAdmin | Database Administration |

---

## 🗄️ DBMS Concepts Implemented

| Concept | Usage |
|---------|------|
| Primary Keys | Unique identification |
| Foreign Keys | Table relationships |
| Constraints | CHECK, UNIQUE |
| SQL Joins | Combined data retrieval |
| Triggers | Automatic warning generation |
| Views | Performance analytics |
| Aggregation | AVG(), MAX() |
| Many-to-Many Relationship | Enrollment system |

---

## 📁 Project Structure

```bash
college_db/
│
├── add_attendance.php
├── add_marks.php
├── add_student.php
├── db.php
├── enroll.php
├── index.php
├── layout.php
├── login.php
├── logout.php
├── performance.php
├── README.md
├── setup.php
├── style.css
├── view_attendance.php
├── view_courses.php
├── view_faculty.php
├── view_marks.php
└── view_students.php
```

---

## ⚙️ Installation & Setup

### 1️⃣ Install XAMPP

Download and install XAMPP.

Start:
- Apache
- MySQL

---

### 2️⃣ Move Project Folder

Copy the project folder into:

```bash
C:\xampp\htdocs\college_db\
```

---

### 3️⃣ Run Setup File

Open your browser and run:

```bash
http://localhost/college_db/setup.php
```

This will automatically:
- Create database
- Create tables
- Insert sample data
- Create trigger
- Create SQL view

---

### 4️⃣ Open the Project

```bash
http://localhost/college_db/index.php
```

---

## 📌 Modules

| Module | Description |
|--------|-------------|
| Dashboard | Overview of the system |
| Students | Manage student records |
| Courses | View course details |
| Enrollment | Student-course enrollment |
| Marks | Add/Edit marks |
| Attendance | Attendance tracking |
| Faculty | Faculty information |
| Performance | Student analytics dashboard |

---

## 🔥 MySQL Trigger Used

```sql
CREATE TRIGGER trg_attendance_warning
AFTER INSERT ON attendance
FOR EACH ROW
BEGIN
    IF NEW.attendance_percentage < 75 THEN
        INSERT INTO warning_log
        (student_id, course_id, attendance_pct)
        VALUES
        (NEW.student_id, NEW.course_id, NEW.attendance_percentage);
    END IF;
END;
```

---

## 📊 SQL View Used

```sql
CREATE VIEW vw_student_performance AS
SELECT 
    s.student_id,
    s.name AS student_name,
    d.dept_name,
    ROUND(AVG(m.marks), 2) AS avg_marks,
    ROUND(AVG(a.attendance_percentage), 2) AS avg_attendance
FROM student s
LEFT JOIN marks m ON m.student_id = s.student_id
LEFT JOIN attendance a ON a.student_id = s.student_id
LEFT JOIN department d ON d.dept_id = s.dept_id
GROUP BY s.student_id, s.name, d.dept_name;
```

---

## 🧪 Demo Workflow

1. Open Dashboard  
2. Add Student  
3. Enroll Student into Course  
4. Add Marks  
5. Edit Marks  
6. View Attendance  
7. Trigger generates warnings automatically  
8. Open Performance Dashboard  

---

## 🌟 Future Enhancements

- Authentication & Authorization
- Student Login Portal
- Faculty Dashboard
- Export Reports (PDF/Excel)
- Responsive Mobile UI
- Graphical Analytics
- Role-based Access Control

---

## Conclusion

This project demonstrates a complete implementation of a centralized academic database system while showcasing practical DBMS concepts using PHP and MySQL.

It is designed for academic learning, mini-project demonstrations, and database management practice.