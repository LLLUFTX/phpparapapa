<?php
trait TestTrait{
  
  // private function method()
  // {
  //   return '!!!';
  // }

  public function method1(){
    return 1;
  }
  abstract public function method2();
}

// class ParentClass{
//   public function method(){
//     return 'parent';
//   }
// }

// class TestClass extends ParentClass {
//   use TestTrait;
//   public function method(){
//     return 'test';
//   }
// }


// $test = new TestClass;
// echo $test->method();