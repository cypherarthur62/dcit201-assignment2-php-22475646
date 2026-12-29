# DCIT201 Assignment 2 – Object-Oriented Programming in PHP

## Student Information

- **Full Name:** Samuel Nana Kojo Arthur
- **Student ID:** 22475646
- **Course:** DCIT201
- **Assignment:** Assignment 2 – OOP Principles in PHP

## Project Description

This project demonstrates the four major Object-Oriented Programming (OOP) principles using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in its own folder and includes a test program.

## Requirements

- PHP 8.1 or later
- Terminal or command-line interface

## Project Structure

```text
dcit201-assignment2-php-22475646/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
│
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   ├── Checkout.php
│   └── index.php
│
└── q4-abstraction/
    ├── Exportable.php
    ├── Timestampable.php
    ├── ReportExporter.php
    ├── CsvExporter.php
    ├── MarkdownExporter.php
    ├── index.php
    └── output/
        ├── student-report.csv
        └── student-report.md
```

## How to Run the Programs

Open the project folder in Terminal and execute:

**Question 1 – Encapsulation**
```bash
php q1-encapsulation/index.php
```

**Question 2 – Inheritance**
```bash
php q2-inheritance/index.php
```

**Question 3 – Polymorphism**
```bash
php q3-polymorphism/index.php
```

**Question 4 – Abstraction**
```bash
php q4-abstraction/index.php
```

## Question 1: Encapsulation – Student Academic Record

The StudentRecord class manages student information and academic scores.

- The student name is private and accessed through getter and setter methods.
- The student ID is public readonly, allowing it to be read but not modified after initialization.
- Scores are private and cannot be accessed directly.
- Invalid scores, duplicate course codes and invalid course codes are rejected.
- The class calculates average scores and assigns grades.

**Difference between private and public readonly:**

Private properties can only be accessed inside their class. Public readonly properties can be accessed from outside the class but cannot be reassigned after initialization.

The student ID is public readonly because it needs to be displayed but must remain unchanged. Scores are private to protect the academic records from unauthorized modification.

## Question 2: Inheritance – Campus Shop Products

The `Product` class is the parent class. `FoodItem` and `ElectronicItem` inherit its properties and methods. `SmartPhone` inherits from `ElectronicItem`, demonstrating multilevel inheritance.

- Protected properties allow child classes to access inherited data.
- The SKU is private to protect product identification.
- The `getSku()`, `getPrice()`, and `getSummary()` methods are final, preventing child classes from overriding them.
- The protected `getAdditionalSummary()` method allows child classes to add their own information to the product summary.
- `FoodItem` adds expiry date and expiry status information.
- `ElectronicItem` adds warranty information.
- `SmartPhone` extends the electronic item summary with storage capacity while retaining warranty information.

**Why is name protected while SKU is private?**

The name is protected because child classes need access to it when extending product functionality. The SKU is private because it should only be accessed through the public `getSku()` method, protecting it from direct modification by child classes.

**Final method test:**

The `getSku()`, `getPrice()`, and `getSummary()` methods are final. To test this, I created a temporary child class that attempted to override `getSku()`.

PHP rejected the attempt and produced this fatal error:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

This confirms that final methods cannot be overridden by child classes. The protected `getAdditionalSummary()` method allows child classes to extend summary information without overriding the final `getSummary()` method.

## Question 3: Polymorphism – Checkout Payment Methods

The PaymentMethod interface defines a common structure for different payment methods.

The implementation includes:

- MobileMoney – 1% transaction fee.
- CardPayment – 2.5% transaction fee.
- CashPayment – no transaction fee.
- BankTransfer – fixed GHS 3.50 fee.

The checkout() function accepts any object implementing PaymentMethod and calculates the payment amount, fee and total.

**How does polymorphism work?**

Polymorphism allows different classes to implement the same interface in different ways. The checkout() function can process all payment types without needing separate conditions for each payment class.

**Adding a new Gift Voucher payment method:**

A GiftVoucher class can implement PaymentMethod and provide its own getName() and getFee() methods. It can then be passed directly to checkout() without changing the checkout function.

## Question 4: Abstraction – Report Exporters

This question demonstrates abstraction using an interface, an abstract class and a trait.

- Exportable defines the required export methods.
- Timestampable provides timestamp functionality.
- ReportExporter is an abstract parent class containing shared export logic.
- CsvExporter generates CSV reports.
- MarkdownExporter generates Markdown reports.

The final export() method builds the report using the methods implemented by the child classes. The saveReport() method saves reports into the output directory.

**Difference between final and abstract classes:**

An abstract class cannot be instantiated directly. It is designed to be inherited by child classes. A final class cannot be extended by another class.

**Roles of the interface, abstract class and trait:**

- Interface: Defines methods that implementing classes must provide.
- Abstract class: Provides shared functionality and requires child classes to implement specific methods.
- Trait: Allows reusable methods to be shared across classes.

## Test Results

All four programs were executed successfully using the PHP command-line interface.

### Question 1 – Encapsulation

**Command:**
```bash
php q1-encapsulation/index.php
```

**Output:**
```text
STUDENT ACADEMIC RECORD
=======================

Student ID: 22475646
Student Name: Samuel Arthur

ADDING VALID SCORES
bool(true)
bool(true)
bool(true)

TESTING INVALID SCORES
bool(false)
bool(false)
bool(false)

ACADEMIC SUMMARY
Number of Courses: 3
Average Score: 77

COURSE GRADES
DCIT 201: A
DCIT 203: B+
DCIT 205: C+
DCIT 207: N/A

TESTING EMPTY NAME
Rejected: Student name cannot be empty.

TESTING PRIVATE SCORES
Access denied: Cannot access private property StudentRecord::$scores

TESTING READONLY STUDENT ID
Change rejected: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2 – Inheritance

**Command:**
```bash
php q2-inheritance/index.php
```

**Output:**
```text
CAMPUS SHOP PRODUCT SYSTEM
==========================

FOOD ITEMS
Product: Milk | Price: GHS 25.00 | SKU: FD001 | Expiry Date: 2026-12-20 | Expired: Yes
Product: Bread | Price: GHS 15.00 | SKU: FD002 | Expiry Date: 2027-01-15 | Expired: No

ELECTRONIC ITEMS
Product: Laptop | Price: GHS 4,500.00 | SKU: EL001 | Warranty: 24 months
Product: Samsung Galaxy | Price: GHS 3,200.00 | SKU: SP001 | Warranty: 12 months | Storage: 256GB

DISCOUNT TEST
Phone price after 10% discount: GHS 2,880.00

INHERITANCE TEST
Phone is a Product: Yes
Phone is an ElectronicItem: Yes
Parent of SmartPhone: ElectronicItem

FINAL METHOD TEST
SKU: SP001
Warranty: 12 months
Storage: 256GB

INVALID DISCOUNT TEST
Rejected: Discount must be between 0 and 100.
```

**Final method override test:**

A temporary child class attempted to override `Product::getSku()`. PHP rejected the attempt:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

### Question 3 – Polymorphism

**Command:**
```bash
php q3-polymorphism/index.php
```

**Output:**
```text
CAMPUS SHOP PAYMENT CHECKOUT
============================

Payment Method: MTN Mobile Money
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: GCB Bank Transfer
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

TOTAL CHECKOUT FEES
GHS 10.50

INVALID PHONE NUMBER TEST
Rejected: Phone number must contain exactly 10 digits and start with 0.
```

### Question 4 – Abstraction

**Command:**
```bash
php q4-abstraction/index.php
```

**Output:**
```text
REPORT EXPORT SYSTEM
====================

CSV REPORT
==========
Student ID,Name,Course,Score
"22475646","Samuel Arthur","DCIT 201","85"
"22475647","John Mensah","DCIT 203","78"
"22475648","Ama Mensah","DCIT 205","92"

Total Records: 3
Generated on 2026-12-29 02:44:15

MARKDOWN REPORT
===============
# Student Academic Report

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 22475646 | Samuel Arthur | DCIT 201 | 85 |
| 22475647 | John Mensah | DCIT 203 | 78 |
| 22475648 | Ama Mensah | DCIT 205 | 92 |

Total Records: 3
Generated on 2026-12-29 02:44:15

SAVING REPORTS
==============
CSV saved to: q4-abstraction/output/student-report.csv
Markdown saved to: q4-abstraction/output/student-report.md

ABSTRACT CLASS TEST
Rejected: Cannot instantiate abstract class ReportExporter
```

**Note:** The report generation timestamp changes each time the program runs.
### Question 1 – Encapsulation
- Valid scores accepted.
- Invalid scores rejected.
- Duplicate course entries rejected.
- Average score calculated correctly.
- Grades assigned correctly.
- Private scores protected.
- Readonly student ID modification rejected.

### Question 2 – Inheritance
- Food expiry checks worked.
- Product summaries displayed correctly.
- Smartphone inherited from ElectronicItem and Product.
- Discount calculation worked.
- Invalid discounts rejected.

### Question 3 – Polymorphism
- Mobile Money fee: GHS 2.00.
- Card payment fee: GHS 5.00.
- Cash fee: GHS 0.00.
- Bank transfer fee: GHS 3.50.
- Total fees: GHS 10.50.
- Invalid phone numbers rejected.

### Question 4 – Abstraction
- CSV export generated successfully.
- Markdown export generated successfully.
- Three student records exported.
- Timestamp generated.
- Both report files saved successfully.
- Abstract class instantiation rejected.

## GitHub Repository

**Repository Link:** [https://github.com/cypherarthur62/dcit201-assignment2-php-22475646.git]

## AI Usage Declaration

I used ChatGPT as an AI-assisted learning tool to support understanding of PHP syntax, object-oriented programming concepts, debugging and testing. I reviewed, implemented and tested the code and executed the programs by myself.