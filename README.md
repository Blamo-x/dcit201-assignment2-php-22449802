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