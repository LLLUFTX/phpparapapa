<?php
require_once '../classes/User.php';
require_once '../classes/Test.php';
require_once '../classes/TestClass.php';

# 2 zadanie
$user = new User('John', 30);
echo $user->getName();
echo $user->getAge();

# 3 zadanie
$test = new Test();
$test->getSum();
$test->method();
$test = new TestClass();
echo $test->method();