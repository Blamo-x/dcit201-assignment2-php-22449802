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

## Question 2 — Inheritance (Campus Shop Products)

This program simulates a campus shop that sells different types
of products such as food items, electronic items and smartphones.

All products have a name, price and stock keeping unit (SKU).
Each type of product also has additional properties depending
on its category.

### Class Hierarchy

```text
Product
├── FoodItem
└── ElectronicItem
    └── SmartPhone
```

### Classes and Their Functions

- Product — Contains the common properties and methods shared by all products. It also handles discounts.
- FoodItem — Adds an expiry date and checks whether a food item has expired.
- ElectronicItem — Adds the warranty period in months.
- SmartPhone — Extends ElectronicItem and adds the storage capacity in gigabytes.

### How to Run

From the main repository folder, run the following commands.

```bash
cd q2-inheritance
php index.php
```

### Program Output

```text
PRODUCT SUMMARIES
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2027-03-15
Fresh Milk (FD-002) - GHS 25.00 | Expiry: 2026-12-20
Desk Fan (EL-001) - GHS 350.00 | Warranty: 12 months
Smartphone (SP-001) - GHS 2500.00 | Warranty: 24 months | Storage: 128 GB

EXPIRY TESTS ON 2026-12-28
Rice expired: No
Milk expired: Yes

DISCOUNT TESTS
Phone SKU: SP-001
Original price: GHS 2500.00
After 10% discount: Smartphone (SP-001) - GHS 2250.00 | Warranty: 24 months | Storage: 128 GB
Discount must be between 0 and 100.
Price after rejected discount: GHS 2250.00

INHERITANCE TESTS
SmartPhone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why can SmartPhone use $this->name but not $this->sku?

The $name property was declared protected in the Product class.
This means that it can be accessed directly within the Product
class and its subclasses.

Although SmartPhone extends ElectronicItem, it also inherits
from Product indirectly through ElectronicItem. This allows
SmartPhone to access $this->name.

However, the $sku property was declared private in the Product
class. This means that it can only be accessed directly within
the Product class itself.

If SmartPhone needs to retrieve its SKU, it can use the public
getSku() method inherited from Product.

### Testing the final Keyword

I attempted to override the getSku() method in the FoodItem
class using the following code.

```php
public function getSku(): string
{
    return "FAKE-001";
}
```

PHP produced the following fatal error (local file path shortened).

```text
Fatal error: Cannot override final method Product::getSku() in q2-inheritance\FoodItem.php on line 30
```

### Explanation

The error occurred because the getSku() method was declared
final in the Product class.

The final keyword prevents subclasses from overriding a method
inherited from their parent class.

For example, if FoodItem were allowed to override getSku(),
it could return a different stock code from the one originally
assigned to the product. This could cause problems when trying
to identify products in the shop.

Declaring getSku() as final ensures that all subclasses use
the same implementation provided by the Product class.

## Question 3 — Polymorphism (Checkout Payment Methods)

This program simulates an online checkout system that allows
customers to make payments using mobile money, bank cards,
cash and bank transfers.

Each payment method has its own way of calculating transaction
fees. However, all four payment methods use the same checkout
function.

### Payment Methods and Their Charges

- MobileMoney — Charges 1% of the transaction amount and supports MTN, Telecel and AirtelTigo.
- CardPayment — Charges 2.5% of the transaction amount and displays only the last four digits of the card number.
- CashPayment — Does not charge any transaction fee.
- BankTransfer — Charges a fixed transaction fee of GHS 3.50 regardless of the amount.

### How to Run

From the main repository folder, run the following commands.

```bash
cd q3-polymorphism
php index.php
```

### Program Output

```text
CHECKOUT TESTS
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (Campus Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

INVALID PHONE TEST
Phone number must be 10 digits starting with 0.
```

### How does checkout() produce different results although its code never changes?

I implemented polymorphism using the PaymentMethod interface.

The interface contains two methods, getName() and getFee(),
which every payment class must implement.

Although all the payment classes have the same method names,
each class provides its own implementation depending on how
it calculates its transaction fee.

For example, when a customer makes a payment of GHS 200 using
mobile money, the transaction fee is GHS 2.00. However, when
the same amount is paid using a bank card, the transaction
fee is GHS 5.00.

The checkout() function accepts any object that implements
the PaymentMethod interface.

When checkout() calls getFee(), PHP executes the method
belonging to the actual payment object passed to the function.

This allows the same checkout() function to produce different
results without having to check the type of payment using
if, switch or instanceof.

### How would I add a new payment method such as a gift voucher?

To support a gift voucher, I would create a new class called
GiftVoucher that implements the PaymentMethod interface.

I would implement the getName() method to return the payment
method's name and the getFee() method to calculate its
transaction fee.

For example, if gift vouchers attract no transaction fees,
the getFee() method would simply return 0.

I would then include the new class file in index.php and add
a GiftVoucher object to the existing payment methods array.

I would not need to change the checkout() function, the
PaymentMethod interface or any of the existing payment classes
because the new class already provides the methods required
by the checkout function.

## Question 4 — Abstraction (Report Exporters)

This program allows lecturers to export student lab scores in
two different formats, CSV and Markdown.

The CSV report can be opened using spreadsheet applications,
while the Markdown report displays the student scores in a
table on GitHub.

Both exporters follow the same procedure for generating reports
but format their contents differently.

### Classes, Interface and Trait

- Exportable — An interface that defines the methods required to export a report and obtain its file extension.
- Timestampable — A trait that provides a method for displaying the date a report was generated.
- ReportExporter — An abstract class that contains the common properties and procedures for generating reports.
- CsvExporter — Formats student scores into comma-separated values.
- MarkdownExporter — Formats student scores into a Markdown table.

The saveReport() function creates an output folder if it does
not already exist and saves each report using its appropriate
file extension.

### How to Run

From the main repository folder, run the following commands.

```bash
cd q4-abstraction
php index.php
```

### Program Output

```text
CSV REPORT
Name,"Lab 1","Lab 2"
"Ama Mensah",85,90
"Kojo Asare",72,78
"Esi Owusu",88,95
Records: 3 - Generated on 2026-12-28

MARKDOWN REPORT
# DCIT 201 Lab Scores

| Name | Lab 1 | Lab 2 |
| --- | --- | --- |
| Ama Mensah | 85 | 90 |
| Kojo Asare | 72 | 78 |
| Esi Owusu | 88 | 95 |

Records: 3 - Generated on 2026-12-28

SAVED FILES
output/scores.csv
output/scores.md

ABSTRACT CLASS TEST
Cannot instantiate abstract class ReportExporter
```

### Generated Reports

The following files are automatically generated when the
program is executed.

- [CSV Report](q4-abstraction/output/scores.csv)
- [Markdown Report](q4-abstraction/output/scores.md)

### Testing the Abstract Class

I attempted to create an object of the ReportExporter class
using the following code.

```php
try {
    new ReportExporter($title, $date);
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}
```

The following error was caught and displayed.

```text
Cannot instantiate abstract class ReportExporter
```

This occurred because ReportExporter was declared as an
abstract class. An abstract class cannot be instantiated
directly.

However, objects of its concrete subclasses, CsvExporter
and MarkdownExporter, can be created because they provide
the required method implementations.

### Why is export() final while formatHeader() and formatRow() are abstract?

I declared the export() method final because both types of
reports should follow the same procedure when being generated.

The program first generates the header, then adds the student
records and finally adds the footer containing the number of
records and the date.

Declaring export() final prevents subclasses from overriding
this procedure.

However, CSV and Markdown reports display information differently.

For example, a CSV report separates values using commas, while
a Markdown report uses vertical bars to separate the columns
of a table.

For this reason, formatHeader() and formatRow() were declared
abstract so that each subclass could provide its own way of
formatting the header and student records.

### What is the difference between the interface, abstract class and trait?

#### Interface

The Exportable interface specifies the methods that every
exporter must provide.

These methods are export() and getFileExtension().

This allows the saveReport() function to work with any object
that implements the Exportable interface.

#### Abstract Class

The ReportExporter abstract class contains the common properties
and methods shared by both exporters.

It stores the title and date of the report and provides the
common procedure for generating reports.

It also allows the subclasses to provide their own implementation
of the formatting methods.

#### Trait

The Timestampable trait contains the stamp() method, which
returns the date on which a report was generated.

Using a trait allows this method to be reused by other classes
without having to write the same method again or extend a
particular parent class.

In this program, the ReportExporter class uses the trait to
include the timestamp in the report footer.

## Acknowledgements

While working on this assignment, I had AI as a study aid to help me make sense of some concepts and error messages, and some support in putting this README together. 