# School Management SaaS

## Project Overview

This project is a **multi-tenant school management platform** built using:

* Laravel
* Filament v4
* MySQL

The platform allows multiple schools to manage their own academic data in a single system.

Each school has its own isolated data using `school_id`.

This project focuses on building a **clean foundation** for a future SaaS product.

---

# System Scope (Phase 1)

The current scope includes:

* School management
* User management
* Teacher management
* Student management
* Academic year management
* Class management
* Subject management
* Class schedules

The system **does NOT include yet**:

* Exam system
* Tutorial video platform
* Payments
* Attendance
* Reports

Those will be implemented in later phases.

---

# Multi-Tenant Strategy

This project uses a **single database multi-tenant approach**.

Every main table must contain:

```
school_id
```

This ensures data isolation between schools.

---

# Core Entities

The system includes these main entities:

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

---

# User Roles

The platform contains four user roles:

```
super_admin
manager
teacher
student
```

Role description:

### Super Admin

Platform owner who manages schools.

### Manager

School administrator.

Responsibilities:

* manage students
* manage teachers
* manage classes
* manage subjects
* manage schedules
* manage academic years

### Teacher

Teacher user.

Responsibilities:

* view classes
* view schedules

### Student

Student user.

Responsibilities:

* view schedules
* view profile
* view class information

---

# Technology Stack

Backend:

* Laravel
* Filament v4
* MySQL

Authentication:

* Laravel built-in authentication

Admin Panel:

* Filament multi panel architecture

---

# Development Goal

The goal of this phase is to build a **stable school data foundation** that will support future modules such as:

* exams
* online learning
* report cards
* school payments
* attendance systems

The architecture must be **clean, scalable, and easy to maintain**.
