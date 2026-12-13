<?php
require_once '../Traits/Trait1.php';
require_once '../Traits/Trait2.php';
require_once '../Traits/Trait3.php';
require_once '../Traits/TestTrait.php';
class Test{
  // use Trait1, Trait2, Trait3{
  //   Trait1::method insteadof Trait2;  
  //   Trait2::method as method2;
  // }

//  use TestTrait {
//   TestTrait::method as public;
//  }
//   use TestTrait;
//   // public function __construct(){
//   //   // echo $this->method1() + $this->method2();
//   //   echo $this->method();
//   // }
//   // public function getSum(){
//   //   echo $this->method1() + $this->method2() + $this->method3(); 
//   // }

//   public function method2(){
//     return 2;
//   }

// }
//   new Test;
use Trait2;
public function __construct(){
  echo $this->method1();
  echo $this->method2();
  echo $this->method3();
}

}
  if (trait_exists('Trait1v'))
  {
    echo "Трейт уществует";
  }
  else echo "Трейта не существует";