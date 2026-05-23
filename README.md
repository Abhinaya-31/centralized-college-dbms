# Centralized College Database Management System
### PHP + MySQL + HTML/CSS — Academic DBMS Project

---

## 📁 File Structure
```
college_db/
├── db.php              ← Database connection (edit password here)
├── layout.php          ← Shared header/nav/footer
├── style.css           ← All styles
├── setup.php           ← ★ RUN THIS FIRST — creates DB + tables + data
├── index.php           ← Dashboard
├── add_student.php     ← Add student (INSERT)
├── view_students.php   ← View students (SELECT + JOIN + SEARCH)
├── view_courses.php    ← View courses (JOIN)
├── enroll.php          ← Enroll student (M:N INSERT)
├── add_marks.php       ← Add marks (INSERT + validation)
├── view_marks.php      ← View & edit marks (SELECT + UPDATE + AVG/MAX)
├── view_attendance.php ← Attendance + Trigger log
├── view_faculty.php    ← Faculty (JOIN)
├── performance.php     ← Performance dashboard (SQL View)
└── README.md
```

---

## 🚀 HOW TO RUN IN VS CODE (Step-by-Step)

### Step 1 — Install XAMPP
1. Download XAMPP from https://www.apachefriends.org
2. Install and open the **XAMPP Control Panel**
3. Click **Start** next to **Apache** and **MySQL**
   - Both should show a green background when running

### Step 2 — Place the Project Files
Copy the entire `college_db` folder to:
```
C:\xampp\htdocs\college_db\
```
So your files are at:
```
C:\xampp\htdocs\college_db\index.php
C:\xampp\htdocs\college_db\db.php
... etc.
```

### Step 3 — Open in VS Code (optional, for editing)
1. Open VS Code
2. File → Open Folder → select `C:\xampp\htdocs\college_db`
3. Install the extension: **PHP Intelephense** (for syntax help)
4. You can edit any `.php` file here

> ⚠️ VS Code does NOT run PHP — it only edits files.
> The actual server is XAMPP (Apache). Files run at `http://localhost/`

### Step 4 — Set Up the Database (REQUIRED)
Open your browser and go to:
```
http://localhost/college_db/setup.php
```
This will:
- Create `college_db` MySQL database
- Create all 8 tables with constraints
- Create the trigger `trg_attendance_warning`
- Create the SQL view `vw_student_performance`
- Insert 5 students, 4 courses, 3 faculty, marks, attendance

### Step 5 — Open the Dashboard
```
http://localhost/college_db/index.php
```

---

## ✅ All Pages & URLs

| Page                  | URL                                          |
|-----------------------|----------------------------------------------|
| Dashboard             | http://localhost/college_db/index.php        |
| View Students         | http://localhost/college_db/view_students.php |
| Add Student           | http://localhost/college_db/add_student.php  |
| View Courses          | http://localhost/college_db/view_courses.php |
| Enroll Student        | http://localhost/college_db/enroll.php       |
| Add Marks             | http://localhost/college_db/add_marks.php    |
| View/Edit Marks       | http://localhost/college_db/view_marks.php   |
| View Attendance       | http://localhost/college_db/view_attendance.php |
| View Faculty          | http://localhost/college_db/view_faculty.php |
| Performance Dashboard | http://localhost/college_db/performance.php  |

---

## 🔄 Does it change the actual database?

**YES — every action directly modifies MySQL:**

| Action | SQL Operation | Table Affected |
|--------|--------------|----------------|
| Add Student | INSERT | student |
| Search Students | SELECT + LIKE | student + department |
| Enroll Student | INSERT | enrollment |
| Add Marks | INSERT | marks |
| Edit Marks | UPDATE | marks |
| View Performance | SELECT from VIEW | vw_student_performance |
| Add Attendance | INSERT + Trigger | attendance → warning_log |

You can verify changes in **phpMyAdmin**:
```
http://localhost/phpmyadmin/
```
→ Select `college_db` → Browse any table

---

## 🗄️ Database Tables & DBMS Concepts

| Table        | Concept Demonstrated             |
|--------------|----------------------------------|
| department   | Primary Key, UNIQUE constraint   |
| student      | Foreign Key → department         |
| faculty      | Foreign Key → department         |
| course       | FK → faculty + department        |
| enrollment   | M:N bridge, UNIQUE(student,course)|
| marks        | CHECK (0–100), FK                |
| attendance   | Trigger source table             |
| warning_log  | Auto-filled by TRIGGER           |

---

## 🔥 Trigger

```sql
CREATE TRIGGER trg_attendance_warning
AFTER INSERT ON attendance
FOR EACH ROW
BEGIN
    IF NEW.attendance_percentage < 75 THEN
        INSERT INTO warning_log (student_id, course_id, attendance_pct)
        VALUES (NEW.student_id, NEW.course_id, NEW.attendance_percentage);
    END IF;
END
```

## 📊 SQL View

```sql
CREATE VIEW vw_student_performance AS
SELECT s.student_id, s.name AS student_name, d.dept_name,
       ROUND(AVG(m.marks), 2) AS avg_marks,
       ROUND(AVG(a.attendance_percentage), 2) AS avg_attendance
FROM student s
LEFT JOIN marks      m ON m.student_id = s.student_id
LEFT JOIN attendance a ON a.student_id = s.student_id
LEFT JOIN department d ON d.dept_id    = s.dept_id
GROUP BY s.student_id, s.name, d.dept_name
```

---

## ⚠️ Troubleshooting

| Problem | Solution |
|---------|----------|
| "Database Connection Failed" | Start MySQL in XAMPP Control Panel |
| "Table doesn't exist" | Run setup.php first |
| Blank white page | Check XAMPP Apache is running |
| "Access denied for root" | Check password in db.php |
| Files not found | Make sure folder is inside `htdocs\college_db\` |

---

## 🧪 Demo Flow (For Presentation)
1. Open Dashboard → show stat cards
2. View Students → show search by name
3. Add Student → submit form → success message → appears in list
4. Enroll Student → select student + course → enrolled
5. Add Marks → submit → go to View Marks
6. View Marks → shows AVG, MAX, Top student
7. Click Edit on any mark → change value → Save → updates database
8. View Attendance → progress bars + Warning badges
9. Warning Log section → show auto-generated rows (trigger proof)
10. Performance Dashboard → show SQL View with ranks
