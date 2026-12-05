<?php

require_once __DIR__ . '/src/Resizable.php';
require_once __DIR__ . '/src/Square.php';
require_once __DIR__ . '/src/Vehicle.php';
require_once __DIR__ . '/src/BankAccount.php';
require_once __DIR__ . '/src/LibraryItem.php';
require_once __DIR__ . '/src/Book.php';
require_once __DIR__ . '/src/DVD.php';
require_once __DIR__ . '/src/File.php';
require_once __DIR__ . '/src/Validation.php';
require_once __DIR__ . '/src/Shape.php';
require_once __DIR__ . '/src/Triangle.php';
require_once __DIR__ . '/src/Rectangle.php';

try {

    // Task 1: Resizable
    echo "<h2>Task 1: Square</h2>";

    $square = new Square(4);

    echo "Original Side: " . $square->getSide() . "<br>";
    echo "Original Area: " . $square->getArea() . "<br>";

    $square->resize(3);

    echo "New Side: " . $square->getSide() . "<br>";
    echo "New Area: " . $square->getArea() . "<br>";


    // Task 2: Vehicle
    echo "<h2>Task 2: Vehicle</h2>";

    $vehicle = new Vehicle("BMW", "318i", 2024);

    echo $vehicle->getDetails();


    // Task 3: BankAccount
    echo "<h2>Task 3: Bank Account</h2>";

    $account = new BankAccount("123456789", 1000);

    
    $account->withdraw(200);

    echo "Balance after withdrawal: "
        . $account->getBalance() . "<br>";

    $account->deposit(500);

    echo "Balance after deposit: "
        . $account->getBalance() . "<br>";

    // Task 4: Library System
    echo "<h2>Task 4: Library System</h2>";

    $book = new Book(
        1,
        "PHP Programming",
        2023,
        "abdo",
        350
    );

    $dvd = new DVD(
        2,
        "Learning OOP",
        2022,
        120,
        "Region 2"
    );

    echo $book->getInfo() . "<br>";
    echo $dvd->getInfo() . "<br>";


    // Task 5: File
    echo "<h2>Task 5: File</h2>";

    $file1 = new File("file1.txt", 10.5);
    $file2 = new File("file2.pdf", 20.5);
    $file3 = new File("file3.jpg", 30.0);
    $file4=new File("file4.jpg", 29.0);
    $files = [$file1, $file2, $file3,$file4];

    echo "Total Size: "
        . File::getTotalSize($files) . " MB";


    // Task 6: Validation
    echo "<h2>Task 6: Validation</h2>";

    var_dump(
        Validation::validateEmail("test@gmail.com")
    );

    echo "<br>";

    var_dump(
        Validation::validatePassword("Password123")
    );

    echo "<br>";

    var_dump(
        Validation::validateName("Ahmed Hassan")
    );

    echo "<br>";

    var_dump(
        Validation::validatePhone("01234567890")
    );

    echo "<br>";

    var_dump(
        Validation::validateAge(25)
    );


    // Task 7: Shapes
    echo "<h2>Task 7: Shapes</h2>";

    $triangle = new Triangle(10, 5);

    $rectangle = new Rectangle(10, 5);

    echo "Triangle Area: "
        . $triangle->calculateArea() . "<br>";

    echo "Rectangle Area: "
        . $rectangle->calculateArea() . "<br>";

} catch (Throwable $e) {

    echo "Error: " . $e->getMessage();

}

?>