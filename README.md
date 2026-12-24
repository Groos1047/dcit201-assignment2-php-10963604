# DCIT 201 Assignment 2 PHP

Name: Dennis Groos

Student ID: 10963604

Repository link: https://github.com/Groos1047/dcit201-assignment2-php-10963604

## How to run

You need PHP 8.1 or newer. Open a terminal in the folder of the question and run the commands.

Question 1

```
cd q1-encapsulation
php index.php
```

Question 2

```
cd q2-inheritance
php index.php
```

Question 3

```
cd q3-polymorphism
php index.php
```

Question 4

```
cd q4-abstraction
php index.php
```

## Question 1 Encapsulation

Output

```
Student: Ama Mensah (10234567)
Average with no scores: 0

--- Valid scores ---
DCIT 201, 85: added
DCIT 203, 72.5: added
MATH 223, 40: added

--- Invalid scores ---
DCIT 205, 120 (above 100): rejected
DCIT 205, -5 (below 0): rejected
DCIT 201, 90 (duplicate): rejected
dcit201, 60 (bad format): rejected

--- Results ---
Courses: 3
DCIT 203 score: 72.5
Average: 65.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: F
Grade for DCIT 299: N/A

--- Name change ---
Trimmed name: [Ama Owusu]

--- Errors caught ---
Empty name: Name cannot be empty
Bad ID: Student ID must be exactly 8 digits
Reading $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId
```

Difference between private and readonly

Private is about who can use the property. Only code inside the class can read it or change it. Readonly is about changing it. It gets a value once and after that it cannot be changed.

The studentId is public and readonly because other code needs to read it but it must never change. The scores are private because they change when we add a score, and every score must pass the checks in addScore() first.

## Question 2 Inheritance

Output

```
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-01
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A16 (PH-001) - GHS 2500.00 | Warranty: 24 months | Storage: 128GB

--- Expiry check ---
Rice expired on 2026-12-24: No
Milk expired on 2026-12-24: Yes

--- 10% discount on the phone ---
Galaxy A16 (PH-001) - GHS 2250.00 | Warranty: 24 months | Storage: 128GB
New price of PH-001: GHS 2250.00

--- Is a SmartPhone a Product? ---
SmartPhone instanceof Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

Why SmartPhone can use name but not sku

The name is protected in Product so the subclasses can use it. The sku is private so only Product can use it. SmartPhone has to call getSku() to get it.

Error when I try to override getSku() in FoodItem

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 29
Stack trace:
#0 {main}
```

The method is final in Product. A subclass can use it but it cannot change it, so PHP stops with an error.

## Question 3 Polymorphism

Output

```
--- Checkout for GHS 200 ---
GHS 200.00 by MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
GHS 200.00 by Card ending in 1234 | Fee: GHS 5.00 | Total: GHS 205.00
GHS 200.00 by Cash | Fee: GHS 0.00 | Total: GHS 200.00
GHS 200.00 by Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Invalid mobile money number ---
Caught: Phone number must be 10 digits starting with 0
```

Why checkout() gives different results

The checkout() function only calls getName() and getFee(). Each payment class has its own version of these two methods, so the result depends on the object we pass in. The code in checkout() stays the same.

Adding a gift voucher

I would add a new GiftVoucher class that implements PaymentMethod and has its own getName() and getFee(). Then I would load it and use it in index.php. I would not need to change checkout(), the interface or the other payment classes.

## Question 4 Abstraction

Output

```
--- CSV ---
Student ID,Name,Score
10234567,Ama Mensah,85
10345678,Kofi Boateng,72
10456789,Esi Owusu,64

Records: 3 | Generated on 2026-12-24

--- Markdown ---
# Lab 1 Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10234567 | Ama Mensah | 85 |
| 10345678 | Kofi Boateng | 72 |
| 10456789 | Esi Owusu | 64 |

Records: 3 | Generated on 2026-12-24

--- Saved files ---
output/lab1-scores.csv
output/lab1-scores.md

--- Abstract class ---
Caught: Cannot instantiate abstract class ReportExporter
```

The saved files are in the q4-abstraction/output folder.

Why export() is final and formatHeader() and formatRow() are abstract

The export() method is final because every report must follow the same steps, which are header, rows and footer. The other two are abstract because CSV and Markdown write them in different ways, so each class has to write its own.

Interface, abstract class and trait

The Exportable interface says what every exporter must have. The ReportExporter abstract class has the code that both exporters share. The Timestampable trait is a small piece of code for the date that any class can use.
