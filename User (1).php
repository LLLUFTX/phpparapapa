<?php
// class User{
//   private $name;
//   private $surn;
//   private $age;


//   public function __construct($name, $surn, $age){
//     $this->name = $name;
//     $this->surn = $surn;
//     $this->age = $age;
//   }

//   public function __tostring()
//   {
//     return $this->name . ' ' . $this->surn;
//   }
//   // public function getName(){
//   //   return $this->name;
//   // }
//   // public function getAge(){
//   //   return $this->age;
//   // }
//   public function __get($property){
//     return $property;
//   }
// }


// class User{
//   public $name;
//   public $surn;
//   public $patronymic;

//   public function __get($property){
//     if ($property == 'full'){
//       return $this->surn . ' ' . $this->name;
//     }
//   }
// }


// ЗАДАНИЕ 4
class User{
  private $name;
  private $age;

  public function __set($prop, $value){
    switch($prop){
      case 'age':
        if ($value > 0 and $value < 99){
          $this->$prop = $value;
        }
      break;

      case 'name':
          $this->$prop = $value;
      break;
      default:
        echo "property not exist";
        break;
    }
  }

  public function __get($prop){
    return $this->$prop;
  }
}
?>