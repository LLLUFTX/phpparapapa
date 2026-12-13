<?php
require_once '../OOP7 (6 pr)/classes/User.php';
require_once '../OOP7 (6 pr)/classes/Test.php';
require_once '../OOP7 (6 pr)/classes/Date.php';

// $user = new User('john', 'Bot', 25);
// echo $user.'<br>';

// $user = new User;
// $user->name = 'Jon';
// $user->surn = 'Smit';

// echo $user->full;


// $test = new Test;
// // $test->prop1 = 2;
// // $test->prop3 = 3;
// // echo $test->prop1.'<br>';
// // echo $test->prop2.'<br>';
// // echo $test->prop3.'<br>';
// // $test->prop3 = 3;
// echo $test->prop3;


// $date = new Date;
// $date->year = 2026;
// $date->month = 12;
// $date->day = 4;

// echo $date->weekDay;

// ЗАДАНИЕ 4
$user = new User;
$user->name = 'Иван';
$user->age = 5;

echo $user->name . ', ' . $user->age;