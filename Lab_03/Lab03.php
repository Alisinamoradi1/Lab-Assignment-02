<?php
// WEB INFORMATION SYSTEMS | PHP OOP LAB_03
// Kabul University | Faculty of Computer Science
// Name: Alisina Moradi
// Student ID: [Your Student ID]
//
// This file contains three tasks:
// Task 1 - Class Constant
// Task 2 - Static Property & Static Method
// Task 3 - Abstract Class & Abstract Method

// ============================================================
// Task 1: Create and Use a Class Constant
// ============================================================
class Library
{
    // A constant is a fixed value owned by the class itself.
    // This value is a constant because the maximum allowed books
    // never changes while the program is running.
    const MAX_BOOKS = 3;
}

// "::" (scope resolution operator) is used to access a class constant
// from outside the class without creating an object.
echo "Maximum books allowed: " . Library::MAX_BOOKS . PHP_EOL;

// ============================================================
// Task 2: Create a Static Property and Static Method
// ============================================================
class StudentCounter
{
    // Static property - the same value is shared by the whole class.
    public static $count = 0;

    // Static method - can be called without creating an object.
    public static function addStudent()
    {
        // "self" refers to the current class; self::$count increments
        // the shared class-level value by 1.
        self::$count++;
    }
}

// Call addStudent() three times directly on the class, no object needed.
StudentCounter::addStudent();
StudentCounter::addStudent();
StudentCounter::addStudent();

// Access the shared static property directly from the class.
echo "Total students: " . StudentCounter::$count . PHP_EOL;

// ============================================================
// Task 3: Create an Abstract Class and Abstract Method
// ============================================================
abstract class Vehicle
{
    // Abstract method: every child class MUST implement (complete) this method.
    abstract public function start();
}

// Car is a child of Vehicle, so it must provide its own version of start().
class Car extends Vehicle
{
    public function start()
    {
        echo "Car engine started." . PHP_EOL;
    }
}

// Bike is another child of Vehicle that also completes the abstract method.
class Bike extends Vehicle
{
    public function start()
    {
        echo "Bike started." . PHP_EOL;
    }
}

// Create one object from each class and call start() on both.
// "new" keyword creates an instance (object) of the class.
$myCar = new Car();
$myCar->start();

$myBike = new Bike();
$myBike->start();