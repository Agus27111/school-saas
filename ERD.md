# ERD – School Management SaaS

This document defines the **Entity Relationship Diagram (ERD)** for the School Management SaaS project.

The system uses a **single database multi-tenant architecture** where each school's data is isolated using `school_id`.

---

# Core Entity Structure

The main hierarchy of the system is:

```
School
 ├── Users
 │     ├── Teachers
 │     └── Students
 │
 ├── Academic Years
 │     └── Classes
 │           └── Class Students
 │
 ├── Subjects
 │
 └── Schedules
```

This structure represents the academic structure of a school.

---

# Entities

## schools

Represents each tenant (school) in the system.

Fields:

```
id
name
slug
address
phone
email
logo
created_at
updated_at
```

Relationships:

```
School hasMany Users
School hasMany Students
School hasMany Teachers
School hasMany Classes
School hasMany Subjects
School hasMany AcademicYears
School hasMany Schedules
```

---

# users

All authentication users.

Fields:

```
id
school_id
name
email
password
role
is_active
created_at
updated_at
```

Roles:

```
super_admin
manager
teacher
student
```

Relationships:

```
User belongsTo School
User hasOne Teacher
User hasOne Student
```

---

# teachers

Teacher profile information.

Fields:

```
id
school_id
user_id
nip
phone
specialization
created_at
updated_at
```

Relationships:

```
Teacher belongsTo School
Teacher belongsTo User
Teacher belongsToMany Subjects
Teacher hasMany Schedules
Teacher may be Homeroom Teacher of Class
```

---

# students

Student profile information.

Fields:

```
id
school_id
user_id
nis
birth_date
gender
address
created_at
updated_at
```

Relationships:

```
Student belongsTo School
Student belongsTo User
Student belongsToMany Classes
```

---

# academic_years

Represents school academic years.

Fields:

```
id
school_id
name
start_date
end_date
is_active
created_at
updated_at
```

Example:

```
2025 / 2026
```

Relationships:

```
AcademicYear belongsTo School
AcademicYear hasMany Classes
AcademicYear hasMany ClassStudents
AcademicYear hasMany Schedules
```

---

# classes

Represents classrooms.

Fields:

```
id
school_id
academic_year_id
name
grade
homeroom_teacher_id
created_at
updated_at
```

Example:

```
1A
1B
2A
```

Relationships:

```
Class belongsTo School
Class belongsTo AcademicYear
Class belongsTo Teacher (homeroom)
Class hasMany ClassStudents
Class hasMany Schedules
```

---

# class_students

Pivot table connecting students to classes.

Fields:

```
id
class_id
student_id
academic_year_id
created_at
updated_at
```

Relationships:

```
ClassStudent belongsTo Class
ClassStudent belongsTo Student
ClassStudent belongsTo AcademicYear
```

Purpose:

Allows students to move classes each academic year.

---

# subjects

Represents school subjects.

Fields:

```
id
school_id
name
code
created_at
updated_at
```

Examples:

```
Mathematics
Science
English
```

Relationships:

```
Subject belongsTo School
Subject belongsToMany Teachers
Subject hasMany Schedules
```

---

# teacher_subjects

Pivot table connecting teachers and subjects.

Fields:

```
id
teacher_id
subject_id
created_at
updated_at
```

Relationships:

```
TeacherSubject belongsTo Teacher
TeacherSubject belongsTo Subject
```

Purpose:

Allows teachers to teach multiple subjects.

---

# schedules

Represents class schedules.

Fields:

```
id
school_id
academic_year_id
class_id
subject_id
teacher_id
day
start_time
end_time
room
created_at
updated_at
```

Example:

```
Monday
08:00 - 09:00
Mathematics
```

Relationships:

```
Schedule belongsTo School
Schedule belongsTo AcademicYear
Schedule belongsTo Class
Schedule belongsTo Subject
Schedule belongsTo Teacher
```

---

# Relationship Overview

```
School
  │
  ├── Users
  │      ├── Teachers
  │      └── Students
  │
  ├── AcademicYears
  │        └── Classes
  │              └── ClassStudents
  │
  ├── Subjects
  │        └── TeacherSubjects
  │
  └── Schedules
```

---

# Key Multi-Tenant Rule

All tenant-based tables must include:

```
school_id
```

Tables that require `school_id`:

```
users
teachers
students
academic_years
classes
subjects
schedules
```

This ensures data isolation between schools.

---

# Migration Order

The correct migration order must be:

```
schools
users
teachers
students
academic_years
classes
class_students
subjects
teacher_subjects
schedules
```

This ensures foreign keys can be created properly.

---

# Future Extensions (Not Implemented Yet)

Future modules will extend this ERD.

Planned tables:

```
exams
exam_questions
exam_options
exam_attempts
exam_answers
tutorials
attendance
payments
report_cards
```

These modules will integrate with:

```
students
teachers
subjects
classes
academic_years
```

---

# Goal of this ERD

This ERD defines a **clean academic foundation** that will support future features such as:

* exam systems
* online learning
* attendance tracking
* school payments
* academic reporting

The database must remain **scalable and maintainable** as the system grows.

END OF ERD
