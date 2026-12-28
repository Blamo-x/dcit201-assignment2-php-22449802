# DCIT 201 — Assignment 2

## Object-Oriented Programming Principles in PHP

**Name:** Appiah Kwame Oheneba Agyabinti  
**Student ID:** 22449802  
**Course:** DCIT 201

**GitHub Repository:**  
https://github.com/Blamo-x/dcit201-assignment2-php-22449802

## Question 1 — Encapsulation (Student Academic Record)

This program simulates a student academic record system that
allows course scores to be added, calculates the student's
average and determines the grade obtained in each course.

The program also prevents invalid scores, duplicate courses
and unauthorised changes to the student's academic record.

### How to Run

From the main repository folder, run the following commands.

```bash
cd q1-encapsulation
php index.php
```

### Program Output

```text
STUDENT DETAILS
ID: 22449802
Name: Ama Mensah
Initial average: 0.00

SCORE TESTS
DCIT 201: true
DCIT 203: true
MATH 223: true
Above 100: false
Below zero: false
Duplicate course: false
Invalid course code: false

RESULTS
Course count: 3
DCIT 201 score: 85
Average: 74.67
DCIT 201 grade: A
DCIT 203 grade: B+
MATH 223 grade: C
DCIT 211 grade: N/A

VALIDATION TESTS
Student ID must be exactly 8 digits.
Name cannot be empty.
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
```

### What is the difference between private and readonly?

The private keyword controls where a property can be accessed
directly. A private property can only be accessed directly
within the class that declares it.

The readonly keyword prevents a property from being reassigned
after it has been initialised.

A private property can still be modified by methods within
the class. However, a readonly property cannot be reassigned
even by a method within the class once it has been initialised
during normal use.

### Why is $studentId public and readonly?

I declared the student ID as public because it should be
possible to view a student's identification number without
having to change it.

I also declared it readonly because a student should maintain
the same identification number once their record has been
created.

For example, if someone could change a student's ID freely,
the student's academic record could be associated with the
wrong person.

### Why is $scores private?

I declared the scores array as private to prevent anyone from
directly adding or modifying course scores from outside the class.

If the scores array were public, someone could easily give
themselves a score of 100 in every course without going through
the necessary checks.

By making the array private, course scores can only be added
through the addScore() method, which checks the course code,
the score range and whether the course has already been added.