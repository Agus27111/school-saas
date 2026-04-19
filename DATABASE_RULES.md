# Database Design Rules

This document defines the database rules for the School Management SaaS project.

All migrations must follow these rules.

---

# Multi-Tenant Rule

Every tenant-based table must include:

```
school_id
```

Tables that must include `school_id`:

```
users
teachers
students
academic_years
classes
subjects
schedules
```

---

# Naming Convention

Table naming rules:

* plural snake_case

Examples:

```
students
teachers
academic_years
class_students
teacher_subjects
```

---

# Primary Keys

All tables must include:

```
id (bigint unsigned)
```

Use Laravel default:

```
$table->id();
```

---

# Foreign Keys

Foreign keys must follow Laravel conventions.

Example:

```
school_id
user_id
class_id
teacher_id
subject_id
```

Example migration:

```
$table->foreignId('school_id')->constrained()->cascadeOnDelete();
```

---

# Timestamp Rules

Every table must include timestamps.

```
$table->timestamps();
```

---

# Pivot Tables

Pivot tables must include timestamps.

Example:

class_students

Fields:

```
id
class_id
student_id
academic_year_id
timestamps
```

Example:

teacher_subjects

```
id
teacher_id
subject_id
timestamps
```

---

# Indexing Rules

Foreign keys must have indexes.

Example:

```
$table->index('school_id');
$table->index('class_id');
$table->index('teacher_id');
```

This ensures performance when the dataset grows.

---

# Soft Deletes

Some tables may use soft deletes.

Recommended tables:

```
students
teachers
classes
subjects
```

Example:

```
$table->softDeletes();
```

---

# Data Integrity

Rules:

* A student belongs to one school
* A teacher belongs to one school
* A class belongs to one academic year
* A schedule belongs to one class
* A subject belongs to one school

These relationships must be enforced through foreign keys.

---

# Migration Order

Migrations must be created in this order:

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

This ensures all foreign keys can be resolved correctly.
