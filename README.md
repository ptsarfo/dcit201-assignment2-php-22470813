# DCIT 201 Assignment 2 – Object-Oriented Programming Principles in PHP

- **Name:** Prince Theophilus Sarfo
- **Student ID:** 22470813
- **Repository:** https://github.com/ptsarfo/dcit201-assignment2-php-22470813

Each question is in its own folder and runs from the command line. Every file starts with `declare(strict_types=1);`. Requires PHP 8.1 or later (tested on PHP 8.4).

| Question | Folder | Run |
|---|---|---|
| Q1 Encapsulation (Student Academic Record) | `q1-encapsulation` | `php index.php` |
| Q2 Inheritance (Campus Shop Products) | `q2-inheritance` | `php index.php` |
| Q3 Polymorphism (Checkout Payment Methods) | `q3-polymorphism` | `php index.php` |
| Q4 Abstraction (Report Exporters) | `q4-abstraction` | `php index.php` |

---

## Question 1: Encapsulation (Student Academic Record)

### How to run
```
cd q1-encapsulation
php index.php
```

### Output
```
Add DCIT 201 (78): accepted
Add MATH 223 (64.5): accepted
Add DCIT 207 (85): accepted
Add DCIT 211 (105, above 100): rejected
Add DCIT 201 (90, duplicate value): rejected
Add dcit201 (70, bad format): rejected
Average: 75.83
Grade DCIT 201: B+
Grade CBAS 210: N/A
Grade DCIT 207: A
Grade MATH 223: C
Empty name rejected: Name cannot be empty
Accessing scores blocked: Cannot access private property StudentRecord::$scores
Changing student Id is not allowed: Cannot modify readonly property StudentRecord::$studentId
```

### private vs readonly, and why $studentId is public readonly while $scores is private

`private` controls who can access a property: only code inside the class can read or change it. `readonly` controls whether it can change: it is set once in the constructor and can never be changed after that, not even inside the class, but if it is public anyone can still read it.

`$studentId` is public and readonly because anyone may need to see a student's ID, but it must never change once the record has been created. `$scores` is private because the scores have to keep changing as courses are added, but only through `addScore()`, which checks the course code format, the 0 to 100 range and duplicates. If `$scores` were public, any random person could write `$record->scores["DCIT 201"] = 90` and give themselves an A without any check.

---

## Question 2: Inheritance (Campus Shop Products)

### How to run
```
cd q2-inheritance
php index.php
```

### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-12-01
Nestle Milo (FD-002) - GHS 70.00 | Expires: 2027-01-17
Binatone Iron (EL-001) - GHS 6,000.00 | Warranty: 8months
Samsung Galaxy S27 (EL-002) - GHS 20,500.00 | Warranty: 12months | Storage: 512GB
Rice expired? yes
Milo expired? no
Phone after 10% discount: Samsung Galaxy S27 (EL-002) - GHS 18,450.00 | Warranty: 12months | Storage: 512GB
Phone is a Product? yes
Phone's parent class: ElectronicItem
ElectronicItem's parent class: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is protected in `Product`, so it can be accessed by `Product` and by every class that extends it, including `SmartPhone`, which extends `ElectronicItem`, which extends `Product`. `$sku` is private, so it belongs only to `Product`: only `Product`'s own code can use `$this->sku`, even though `SmartPhone` inherits from `Product`. If `SmartPhone` needs the SKU, it has to call the public `getSku()` method instead.

### Trying to override getSku() in FoodItem
Error:
```
Fatal error: Cannot override final method Product::getSku() in C:\Users\merry\Desktop\dcit201-assignment2-php-22470813\q2-inheritance\FoodItem.php on line 28
```

`getSku()` is marked `final` in `Product`, so no class that extends `Product` can override it. `FoodItem` still inherits `getSku()` and can call it, but it cannot replace it with its own version, so PHP stops with a fatal error. The shop wants this because the SKU is the stock code used to track every product, so it must always be reported the same way and no product type should be able to return a different or fake SKU.

---

## Question 3: Polymorphism (Checkout Payment Methods)

### How to run
```
cd q3-polymorphism
php index.php
```

### Output
```
GHS 200.00 via Mobile Money (MTN 0241234567) | fee GHS 2.00 | total GHS 202.00
GHS 200.00 via Card ending 4444 | fee GHS 5.00 | total GHS 205.00
GHS 200.00 via Cash | fee GHS 0.00 | total GHS 200.00
GHS 200.00 via Bank Transfer (GCB Bank) | fee GHS 3.50 | total GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Phone must be 10 digits starting with 0
```

### How checkout() gives a different result for each object

`checkout()` only calls `$method->getFee($amount)` and `$method->getName()` on whatever `PaymentMethod` it is given. Each class implements those methods in its own way, so each object answers differently: for `CashPayment`, `getFee()` returns 0, while for `CardPayment` it returns 2.5% of the amount. `checkout()` never checks which class it has; the object itself decides the fee and the name.

### Supporting a new payment type (gift voucher)

To support a gift voucher, I would need to add a new `GiftVoucher` class that implements `PaymentMethod`, with its own `getName()` and `getFee()` methods. I would not need to change `checkout()`, the `PaymentMethod` interface or any of the existing payment classes, because `checkout()` already accepts any object that implements `PaymentMethod`.

---

## Question 4: Abstraction (Report Exporters)

### How to run
```
cd q4-abstraction
php index.php
```
The two exported files are saved in `q4-abstraction/output/` (`lab-scores.csv` and `lab-scores.md`).

### Output
```
student_id,name,score
22470613,Ama Mensah,88
22447819,Kojo Bempah,73
22461039,Kwaku Asempa,59
3 records | Generated on 2026-12-27

# DCIT 201 Lab Scores

| student_id | name | score |
| --- | --- | --- |
| 22470613 | Ama Mensah | 88 |
| 22447819 | Kojo Bempah | 73 |
| 22461039 | Kwaku Asempa | 59 |

3 records | Generated on 2026-12-27

Saved: output/lab-scores.csv
Saved: output/lab-scores.md
ReportExporter blocked: Cannot instantiate abstract class ReportExporter
```

### Why export() is final while formatHeader() and formatRow() are abstract

`export()` is final because the steps are the same for every exporter: the header, then one line for each row, then the footer. Making it final means no subclass can override it and change that order or skip a step, but it is still public, so any code can call it. `formatHeader()` and `formatRow()` are abstract because the way each line looks is unique to each format: CSV separates values with commas, while Markdown uses a `#` heading and a table with `|` pipes. `ReportExporter` cannot know which format is wanted, so every exporter must write its own version of these methods.

### Roles of the interface, the abstract class and the trait

The interface (`Exportable`) only lists empty methods, `export()` and `getFileExtension()`, that anything exportable must have. It is a promise, which is why `saveReport()` can accept any `Exportable` without knowing whether it is CSV or Markdown.

The abstract class (`ReportExporter`) holds the code that is shared: the title and date, the final `export()` method and `formatFooter()`. It is a template for `CsvExporter` and `MarkdownExporter`, and each child class adds its own unique details by writing `formatHeader()`, `formatRow()` and `getFileExtension()`.

The trait (`Timestampable`) is not a class; it is a reusable piece of code, the `stamp()` method, that is copied into any class with the `use` keyword. `ReportExporter` uses it for the footer, but other unrelated classes could also use it, without having to extend anything.

---

## Use of AI tools

I had some PHP knowledge from class, including constructors, functions and traits. I used Claude (an AI assistant) to explain the PHP features I had not used before, such as constructor property promotion, readonly, match, enums and the file functions, and for debugging: it explained my errors and pointed out mistakes in my code. For the methods, it directed me on how the structure (skeleton) should look, and I filled it in; some of these skeletons included complete lines, such as the regex patterns, the Markdown table formatting and the try/catch blocks. I typed all the code myself. My README answers are my own, with the wording tidied by Claude.
