# DCIT 201 – Programming I

## Assignment 2: Object-Oriented Programming Principles in PHP

### Student Information

- **Full Name:** Raheem Nortei Adom
- **Student ID:** 22445246
- **Course:** DCIT 201 – Programming I
- **Academic Year:** 2026/2027
- **GitHub Repository:** [https://github.com/Raheemadom-87/dcit201-assignment2-php-22445246](https://github.com/Raheemadom-87/dcit201-assignment2-php-22445246)

### Project Description

This assignment demonstrates the four fundamental principles of object-oriented programming in PHP: encapsulation, inheritance, polymorphism and abstraction.

### Project Structure

- `q1-encapsulation` – Student Academic Record
- `q2-inheritance` – Campus Shop Products
- `q3-polymorphism` – Checkout Payment Methods
- `q4-abstraction` – Report Exporters

### How to Run

Open a terminal in the relevant question folder and execute the commands below.

**Question 1 – Encapsulation**
```bash
php index.php
```

**Question 2 – Inheritance**
```bash
php index.php
```

**Question 3 – Polymorphism**
```bash
php index.php
```

**Question 4 – Abstraction**
```bash
php index.php
```

### Program Outputs

#### Question 1 – Encapsulation

STUDENT ACADEMIC RECORD DEMO

Student ID: 22467893
Student Name: Ibrahim

Adding Valid Scores
Add DCIT 201 (84.5): Success
Add DCIT 203 (76.0): Success
Add MATH 223 (62.0): Success

Testing Score Validation
Score > 100 (DCIT 205, 105): Rejected
Duplicate course (DCIT 201, 90): Rejected
Bad format lowercase (dcit 205, 80): Rejected
Bad format no space (DCIT205, 80): Rejected

Academic Summary
Courses Taken: 3
Average Score: 74.17
Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 223: C
Grade for Unregistered Course (STAT 201): N/A

Encapsulation & Immutability Checks
Caught InvalidArgumentException (Empty Name): Student name cannot be empty.
Caught Error (Accessing Private $scores): Cannot access private property StudentRecord::$scores
Caught Error (Modifying Readonly $studentId): Cannot modify readonly property StudentRecord::$studentId

#### Question 2 – Inheritance

PRODUCT SUMMARIES
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Evaporated Milk (FD-002) - GHS 18.50 | Expires: 2026-11-01
HP ProBook (EL-101) - GHS 6500.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-201) - GHS 4800.00 | Warranty: 24 months | Storage: 128GB

EXPIRY CHECK (2026-12-27)
Jasmine Rice expired? No
Evaporated Milk expired? Yes

DISCOUNT TEST
After 10% discount: Samsung Galaxy A55 (SP-201) - GHS 4320.00 | Warranty: 24 months | Storage: 128GB

INHERITANCE CHECK
Is $phone an instance of Product? Yes
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product


#### Question 3 – Polymorphism

CHECKOUT RECEIPTS
Method: MTN Mobile Money (0244123456) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 0366 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

VALIDATION TEST
Rejected invalid Mobile Money: Invalid phone number '12345'. Must be 10 digits starting with 0.

#### Question 4 – Abstraction

CSV REPORT
Student ID,Name,Course,Score
10987654,Hafiz,DCIT 201,85
10876543,Majid,DCIT 201,76
10765432,Mustapha,DCIT 201,92
Total Records: 3
Generated on 2026-12-27

MARKDOWN REPORT
# Student Lab Scores

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 10987654 | Hafiz | DCIT 201 | 85 |
| 10876543 | Majid | DCIT 201 | 76 |
| 10765432 | Mustapha | DCIT 201 | 92 |
Total Records: 3
Generated on 2026-12-27

SAVING REPORTS
CSV saved to: C:\Users\USER\PhpstormProjects\q4-abstraction/output/lab_scores.csv
Markdown saved to: C:\Users\USER\PhpstormProjects\q4-abstraction/output/lab_scores.md

ABSTRACT CLASS TEST
Caught Error: Cannot instantiate abstract class ReportExporter


---

### Question 1 – Encapsulation

**Explain the difference between private and readonly.**

The `private` and `readonly` keywords serve different purposes in PHP. The `private` access modifier controls the visibility of a property, allowing it to be accessed directly only within the class where it is declared.

The `readonly` keyword prevents a property from being reassigned after it has been initialized. However, it does not necessarily restrict access to the property.

**Why is `$studentId` public and readonly while `$scores` is private?**

The `$studentId` property is declared public and readonly because it should be accessible from outside the class but must not be changed after the student record has been created.

The `$scores` property is private because scores should only be added through the `addScore()` method. This ensures that every score is validated before being stored and prevents direct modifications that could violate the class rules.

### Question 2 – Inheritance

**Product class hierarchy**

```text
                 Product
                    |
          ---------------------
          |                   |
       FoodItem          ElectronicItem
                              |
                          SmartPhone
```

**Attempt to override getSku() in FoodItem**

PHP error:

Cannot override final method Product->getSku()

**Explanation**

The `getSku()` method in the `Product` class is declared `final`. In PHP, a final method cannot be overridden by a subclass.

Therefore, `FoodItem` cannot provide another implementation of `getSku()`. This protects the original implementation in the parent class and ensures that subclasses use the inherited method.

**Why can SmartPhone use `$this->name` but not `$this->sku`?**

The `$name` property is declared `protected` in the `Product` class. Protected properties can be accessed within the declaring class and its subclasses. Since `SmartPhone` inherits indirectly from `Product`, it can access `$this->name`.

However, `$sku` is declared `private`. Private properties can only be accessed directly within the class where they are declared. Therefore, `SmartPhone` cannot access `$this->sku` directly. It must use the public `getSku()` method inherited from `Product`.

### Question 3 – Polymorphism

**How does checkout() produce different results for each payment object without changing its code?**

The `checkout()` function accepts an object that implements the `PaymentMethod` interface. Different payment classes provide their own implementations of the `getName()` and `getFee()` methods.

When the function calls these methods, PHP executes the implementation belonging to the actual payment object supplied. Consequently, mobile money, card payment, cash payment and bank transfer can produce different results through the same `checkout()` function.

This demonstrates runtime polymorphism because the same function can handle different payment objects without needing to identify their individual classes.

**What would be needed to support a new payment type such as a gift voucher?**

To support a new payment type, I would create a new class that implements the `PaymentMethod` interface. The new class would provide its own implementations of `getName()` and `getFee()`.

The existing `checkout()` function would not need to change because it already accepts any object that implements the `PaymentMethod` interface. This makes the system easier to extend and maintain.

### Question 4 – Abstraction

**Why is export() final while formatHeader() and formatRow() are abstract?**

The `export()` method is declared `final` because it defines the overall procedure for generating a report. It ensures that every report follows the same sequence of generating the header, formatting the rows and producing the footer.

Declaring it final prevents subclasses from overriding the method and changing the overall report-generation procedure.

The `formatHeader()` and `formatRow()` methods are abstract because different report formats require different formatting rules. For example, CSV reports use comma-separated values, while Markdown reports use Markdown table formatting.

Therefore, each concrete exporter must provide its own implementation of these abstract methods.

**Compare the roles of the interface, abstract class and trait.**

**Interface – Exportable**

The `Exportable` interface defines a contract that implementing classes must follow. It specifies the `export()` and `getFileExtension()` methods that implementing classes must provide.

**Abstract Class – ReportExporter**

The `ReportExporter` abstract class provides a common structure and shared functionality for report exporters. It contains the title, date, timestamp functionality and the general report-exporting procedure. It also declares abstract methods that subclasses must implement.

**Trait – Timestampable**

The `Timestampable` trait provides reusable timestamp functionality through the `stamp()` method. It allows the `ReportExporter` class to use this functionality without requiring inheritance from another class.

Together, the interface, abstract class and trait promote code reusability, consistency and maintainability.

### AI Tool Usage

I used ChatGPT to explain object-oriented programming concepts, clarify assignment requirements and understand PHP syntax and error messages. I wrote and tested the PHP implementations myself.
