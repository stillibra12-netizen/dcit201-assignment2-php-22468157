# DCIT 201 - Assignment 2: Object-Oriented Programming in PHP

## A. Student Information
- **Full Name:** IBRAHIM LAWAL
- **Student ID:** 22468157

## B. Public GitHub Repository
- **Repository Link:** https://github.com/stillibra12-netizen/dcit201-assignment2-php-22468157

## C. How to Run Each Question

### Question 1 (Encapsulation)
```bash
cd q1-encapsulation
php index.php
```

### Question 2 (Inheritance)
```bash
cd q2-inheritance
php index.php
```

### Question 3 (Polymorphism)
```bash
cd q3-polymorphism
php index.php
```

### Question 4 (Abstraction)
```bash
cd q4-abstraction
php index.php
```

## D. Program Outputs

### Question 1 Output
```text
Student: Ibrahim Lawal (ID: 22468157)
Initial Average: 0

Adding DCIT 201 (85.5): Added
Adding DCIT 203 (72.0): Added
Adding MATH 223 (64.0): Added
Adding STAT 221 (41.0): Added
Adding score > 100 (DCIT 205, 105): Rejected
Adding duplicate (DCIT 201, 90): Rejected
Adding bad format (dcit201, 75): Rejected

Course Count: 4
Average Score: 65.63
Grade DCIT 201: A
Grade DCIT 203: B
Grade MATH 223: C
Grade STAT 221: F
Grade DCIT 299 (unregistered): N/A

Caught empty name error: Name cannot be empty.
Caught private $scores access error: Cannot access private property StudentRecord::$scores
Caught readonly $studentId modification error: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2 Output
```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Evaporated Milk (FD-002) - GHS 18.50 | Expires: 2026-11-30
Electric Kettle (EL-101) - GHS 180.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-201) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB

Is Jasmine Rice expired on 2026-12-27? No
Is Evaporated Milk expired on 2026-11-30? Yes

Applying 10% discount to SmartPhone...
Updated SmartPhone: Samsung Galaxy A55 (SP-201) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB

Is SmartPhone instanceof Product? Yes
Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product
```

### Question 3 Output
```text
Method: MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 7741 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: GCB Bank Transfer | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Caught invalid MoMo number: Mobile money number must be 10 digits starting with 0.
```

### Question 4 Output
```text
--- CSV Export ---
Student ID,Name,Course,Score
22468157,Ibrahim Lawal,DCIT 201,88
22468190,Ama Mensah,DCIT 201,92
22468214,Kwame Boateng,DCIT 201,76
Total records: 3 | Generated on 2026-12-27

--- Markdown Export ---
# DCIT 201 Lab Scores

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 22468157 | Ibrahim Lawal | DCIT 201 | 88 |
| 22468190 | Ama Mensah | DCIT 201 | 92 |
| 22468214 | Kwame Boateng | DCIT 201 | 76 |

*Total records: 3 | Generated on 2026-12-27*

Saved CSV to: output/lab_scores.csv
Saved Markdown to: output/lab_scores.md

Caught abstract instantiation error: Cannot instantiate abstract class ReportExporter
```

## E. Answers to "In your README" Questions

### Question 1: Encapsulation
**Explain the difference between `private` and `readonly`, and why `$studentId` is `public` and `readonly` while `$scores` is `private`.**
- **Difference between `private` and `readonly`:** `private` controls *visibility*—only methods inside the declaring class can read or modify the property. `readonly` controls *mutability*—the property can be initialized only once (usually in the constructor), after which any attempt to overwrite it throws an `Error`, regardless of visibility.
- **Why `$studentId` is `public readonly`:** External code (such as transcript printers or other services) needs to read a student's ID directly without needing a getter, while `readonly` guarantees that the ID cannot be altered once the record is created.
- **Why `$scores` is `private`:** Scores must be validated (valid course code format, range 0–100, and no duplicate entries) before being stored. Making `$scores` `private` forces all modifications through `addScore()`, preventing external code from inserting invalid grades or corrupting the array.

### Question 2: Inheritance
**Why can `SmartPhone` use `$this->name` but not `$this->sku`?**
- In `Product`, `$name` is declared `protected`, which makes it accessible within `Product` and all of its subclasses (`ElectronicItem` and `SmartPhone`). By contrast, `$sku` is declared `private`, meaning it is accessible *only* inside `Product` itself—subclasses cannot access it directly and must call `$this->getSku()`.

**Fatal Error when trying to override `getSku()` in `FoodItem`:**
```text
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 18
```
- **Explanation:** `getSku()` is marked with the `final` keyword in `Product`. In PHP, a `final` method cannot be overridden by any child class, ensuring that every product's SKU retrieval behaves consistently and cannot be altered by subclasses.

### Question 3: Polymorphism
**How does `checkout()` give a different result for each object although its code never changes?**
- `checkout()` accepts any object implementing the `PaymentMethod` interface (`PaymentMethod $method`). Because of **polymorphism (dynamic dispatch)**, PHP calls the specific implementation of `getName()` and `getFee()` belonging to the actual runtime object (`MobileMoney`, `CardPayment`, `CashPayment`, or `BankTransfer`) without `checkout()` needing `if`, `switch`, or `instanceof` checks.

**What would you need to add, and what would you not need to change, to support a new payment type such as a gift voucher?**
- **What to add:** Create a new class (e.g., `GiftVoucher`) that implements `PaymentMethod` and defines its own `getName()` and `getFee(float $amount)` methods.
- **What NOT to change:** You would **not** need to modify `PaymentMethod`, any of the existing payment classes, or the `checkout()` function.

### Question 4: Abstraction
**Why is `export()` `final` while `formatHeader()` and `formatRow()` are `abstract`?**
- This follows the **Template Method design pattern**. `export()` defines the fixed, invariant algorithm skeleton (extract columns -> format header -> format each row -> append footer). Marking `export()` as `final` prevents subclasses from breaking that workflow. Meanwhile, `formatHeader()` and `formatRow()` are `abstract` because each output format (CSV vs. Markdown) formats those parts differently, forcing every concrete subclass to supply its own implementation.

**Compare the roles of the interface, the abstract class, and the trait in your solution:**
- **Interface (`Exportable`):** Defines the public contract (`export()` and `getFileExtension()`) that any exporter must fulfill so functions like `saveReport()` can work with any exporter uniformly.
- **Abstract Class (`ReportExporter`):** Provides a shared base implementation (`"is-a"` relationship) holding common state (`$title`, `$date`), shared footer logic, and the `final` `export()` template method while leaving format-specific steps abstract.
- **Trait (`Timestampable`):** Provides horizontal code reuse (`stamp()`) that can be mixed into `ReportExporter` (or any unrelated class) without needing inheritance.

