# Filament Architecture

This document defines the Filament admin panel structure for the School Management SaaS project.

The system must use **multiple Filament panels**.

---

# Panels

The application should include the following panels:

```
SuperAdminPanel
ManagerPanel
TeacherPanel
StudentPanel
```

Each panel has its own navigation and permissions.

---

# Super Admin Panel

Purpose:
Platform owner administration.

Navigation:

```
Dashboard
Schools
Users
System Logs
```

Responsibilities:

* create schools
* manage platform users
* monitor system

---

# Manager Panel

Purpose:
School administrator panel.

Navigation:

```
Dashboard
Academic Years
Classes
Students
Teachers
Subjects
Schedules
```

Responsibilities:

* manage school data
* manage students
* manage teachers
* manage schedules

---

# Teacher Panel

Purpose:
Teacher workspace.

Navigation:

```
Dashboard
My Classes
My Schedule
Subjects
```

Teachers can:

* see assigned classes
* view schedules

---

# Student Panel

Purpose:
Student dashboard.

Navigation:

```
Dashboard
My Profile
My Class
My Schedule
```

Students can:

* view class information
* view schedules

---

# Filament Resources

Each main model should have a Filament resource.

Resources:

```
SchoolResource
UserResource
TeacherResource
StudentResource
AcademicYearResource
ClassResource
SubjectResource
ScheduleResource
```

---

# Authorization

Use Laravel Policies for access control.

Example:

```
StudentPolicy
TeacherPolicy
ClassPolicy
SchedulePolicy
```

Permissions should be role-based.

---

# UI Rules

Filament forms should follow these rules:

* Use sections for grouping fields
* Use select fields for relationships
* Use date pickers for date fields
* Use validation rules in forms

Example:

```
Select::make('teacher_id')
->relationship('teacher', 'name')
```

---

# Navigation Structure

Manager Panel navigation order:

```
Dashboard
Academic Years
Classes
Students
Teachers
Subjects
Schedules
```

This order reflects real school workflows.

---

# Future Extensions

Future modules will add resources for:

```
Exams
Questions
Results
Attendance
Payments
Report Cards
```

These resources should follow the same architecture.
