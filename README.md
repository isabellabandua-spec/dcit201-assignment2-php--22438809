# DCIT 201 Assignment 2: Object-Oriented PHP

Name: Bandua Issabella Selasi Dzifa

Student ID: 22438809

Repository: https://github.com/isabellabandua-spec/dcit201-assignment2-php--22438809

## How to run

You need PHP 8.1 or newer. Each question is in its own folder. Go into the folder and run index.php:

```bash
cd q1-encapsulation
php index.php
```

Do the same for q2-inheritance, q3-polymorphism and q4-abstraction.

## Question 1: Encapsulation

### Output

```text
Question 1: Encapsulation

Invalid ID rejected: Student ID must be exactly 8 digits, got "1234".
Created record for Bandua Issabella Selasi Dzifa (ID 22438809)
Average with no scores: 0

Adding valid scores
addScore('DCIT 201', 85): accepted
addScore('DCIT 203', 77.5): accepted
addScore('MATH 223', 62): accepted
addScore('STAT 111', 48): accepted
addScore('UGRC 150', 40): accepted

Invalid scores
addScore('DCIT 205', 105): rejected (score above 100)
addScore('DCIT 205', -3): rejected (score below 0)
addScore('DCIT 201', 90): rejected (duplicate course)
addScore('dcit201', 70): rejected (bad course code)
addScore('DCI 2011', 70): rejected (bad course code)

Summary
Course count: 5
Average: 62.5
getScore('DCIT 203'): 77.5

Grades
DCIT 201 (85): A
DCIT 203 (77.5): B+
MATH 223 (62): C
STAT 111 (48): E
UGRC 150 (40): F
DCIT 299 (not added): N/A

Encapsulation checks
Empty name rejected: Name cannot be empty.
Name is still: Bandua Issabella Selasi Dzifa
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
Student ID is still: 22438809
```

### Private and readonly

private decides who can use a property. Only code inside the class can read or change it. That is why `$record->scores` fails from outside the class.

readonly decides when a property can be changed. It is set once, in the constructor, and can never be changed again. Other code can still read it if it is public. That is why `$record->studentId = '99999999'` fails.

`$studentId` is public and readonly because other code needs to read the ID, but it must never change. The constructor checks it once (exactly 8 digits), so after that it is always valid and safe to show.

`$scores` is private because every score must be checked first: the course code format, the range 0 to 100, and no duplicates. If the array were public, any code could put in a wrong score and skip these checks. readonly would not work here, because the array has to grow each time a score is added. So the only way in is `addScore()`, and the only ways to read are `getScore()`, `getCourseCount()`, `getAverage()` and `getGrade()`.

## Question 2: Inheritance

### Output

```text
Question 2: Inheritance

Summaries
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Butter Bread (FD-002) - GHS 15.00, expires 2026-12-20
Electric Kettle (EL-001) - GHS 250.00, 12 months warranty
Tecno Spark 20 (EL-002) - GHS 2,400.00, 24 months warranty, 128GB storage

Expiry checks (today is 2026-12-27)
FD-001 expires 2027-06-30: not expired
FD-002 expires 2026-12-20: EXPIRED

Discount
Before: Tecno Spark 20 (EL-002) - GHS 2,400.00, 24 months warranty, 128GB storage
After 10% off: Tecno Spark 20 (EL-002) - GHS 2,160.00, 24 months warranty, 128GB storage
getPrice(): 2,160.00
Invalid discount rejected: Discount must be between 0 and 100 percent.
Bad expiry date rejected: Expiry date must be in Y-m-d format, got "27/12/2026".

Class hierarchy
$phone instanceof SmartPhone: true
$phone instanceof ElectronicItem: true
$phone instanceof Product: true
$rice instanceof ElectronicItem: false
get_parent_class($phone): ElectronicItem
get_parent_class(get_parent_class($phone)): Product
Class and parents: SmartPhone, ElectronicItem, Product

Visibility
Inside SmartPhone, $this->name = "Tecno Spark 20"
Inside SmartPhone, $this->sku fails: Undefined property: SmartPhone::$sku
Use getSku() instead: EL-002
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is protected in Product. Protected properties can be used by the class and by every class that extends it, so SmartPhone can read `$this->name`.

`$sku` is private in Product. Private properties belong only to the class that declares them. Child classes cannot see them, so inside SmartPhone PHP reports "Undefined property: SmartPhone::$sku". SmartPhone must use `getSku()` instead. That method is in Product, so it is allowed to read `$sku`.

### Overriding getSku() in FoodItem

I added this method to FoodItem in a test file:

```php
public function getSku(): string
{
    return 'FOOD-' . parent::getSku();
}
```

The error:

```text
PHP Fatal error:  Cannot override final method Product::getSku() in override.php on line 6
```

getSku() is declared final in Product. final means a child class cannot replace the method. PHP checks this when it loads the class, so the program stops before it runs. This protects the SKU: every product must return its stock code the same way. Child classes can still call getSku(), but they cannot change it.

## Question 3: Polymorphism

### Output

```text
Question 3: Polymorphism

Checkout for GHS 200.00
Amount GHS 200.00, paid by MTN Mobile Money (0241234567), fee GHS 2.00, total GHS 202.00
Amount GHS 200.00, paid by Card ending 3456, fee GHS 5.00, total GHS 205.00
Amount GHS 200.00, paid by Cash, fee GHS 0.00, total GHS 200.00
Amount GHS 200.00, paid by Bank Transfer (GCB Bank), fee GHS 3.50, total GHS 203.50

Total of all fees: GHS 10.50

Network enum
MTN: MTN
Telecel: Telecel
AirtelTigo: AirtelTigo
Network::from('Telecel'): Telecel
Network::tryFrom('Vodafone'): NULL

Invalid input
Rejected: Phone number must be 10 digits starting with 0, got "024123456".
Rejected: Phone number must be 10 digits starting with 0, got "2441234567".
Rejected: Phone number must be 10 digits starting with 0, got "02412345ab".
```

### How checkout() gives a different result for each object

checkout() only knows that it gets a PaymentMethod. It calls `getFee()` and `getName()` on that object. While the program runs, PHP calls the method of the real object that was passed in. MobileMoney charges 1%, CardPayment charges 2.5%, CashPayment charges nothing, and BankTransfer charges GHS 3.50. The code in checkout() is the same every time. The results differ because each object has its own version of the methods. So checkout() needs no if, switch or instanceof.

### Adding a gift voucher

What to add: one new class, `GiftVoucher`, that implements PaymentMethod and has its own `getName()` and `getFee()`. Then create a GiftVoucher object where the payment methods are listed.

What does not change: checkout(), the PaymentMethod interface, the Network enum and the four existing payment classes.

## Question 4: Abstraction

### Output

```text
Question 4: Abstraction

CsvExporter
student_id,name,lab1,lab2,total
10012345,Ama Mensah,18,17,35
10012346,Kwame Boateng,15,19,34
10012347,Esi Owusu,20,16,36
10012348,Yaw Asante,12,14,26
4 records. Generated on 2026-12-27
Saved to: output/lab_scores.csv

MarkdownExporter
# DCIT 201 Lab Scores

| student_id | name | lab1 | lab2 | total |
| --- | --- | --- | --- | --- |
| 10012345 | Ama Mensah | 18 | 17 | 35 |
| 10012346 | Kwame Boateng | 15 | 19 | 34 |
| 10012347 | Esi Owusu | 20 | 16 | 36 |
| 10012348 | Yaw Asante | 12 | 14 | 26 |

4 records. Generated on 2026-12-27
Saved to: output/lab_scores.md

Checks
CsvExporter instanceof Exportable: true
CsvExporter instanceof ReportExporter: true
ReportExporter uses traits: Timestampable
stamp(): Generated on 2026-12-27
Error: Cannot instantiate abstract class ReportExporter
Empty export rejected: Cannot export an empty list of rows.
```

The saved files are q4-abstraction/output/lab_scores.csv and q4-abstraction/output/lab_scores.md.

### Why export() is final and formatHeader() and formatRow() are abstract

The steps of an export are the same for every format: the header, then one line for each row, then the footer. export() holds these steps. It is final so no child class can change the order or skip a step, and every report comes out complete.

The formatting is what changes between formats. CSV uses commas and Markdown uses a table. ReportExporter cannot know how each format looks, so formatHeader() and formatRow() are abstract, and every exporter must write its own. formatFooter() has a normal version that works for both exporters. MarkdownExporter only adds a blank line before it.

### Interface, abstract class and trait

The interface Exportable lists what an exporter must do: export() and getFileExtension(). It has no code. saveReport() asks only for an Exportable, so it works with any exporter.

The abstract class ReportExporter holds the shared parts: the title, the date, the fixed export() steps and the footer. It leaves only the formatting to CsvExporter and MarkdownExporter. You cannot create a ReportExporter object directly.

The trait Timestampable gives one reusable method, stamp(). ReportExporter uses it to write `Generated on <date>` in the footer. A trait shares code without being a parent class, so any other class could use it too.
