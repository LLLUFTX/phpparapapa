<?php
require_once '../Helpers/Helper1.php';
require_once '../Helpers/Helper2.php';
class User{
  use Helper1, Helper2;
  public function __construct($name, $age){
    $this->name=$name;
    $this->age =$age;
  }
}