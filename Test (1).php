<?php
class Test {
  // public $prop1 = 1;
  private $prop1 = 1;
  private $prop2 = 2;

  public function __set($property, $value){
    switch($property){
      case 'prop1':
        if ($value > 0 and $value < 10){
          $this->$property = $value;
        }
      break;

      case 'prop2':
        if ($value > 10 and $value < 20){
          $this->$property = $value;
        }
      break;
      default:
        echo "property not exist";
        break;
    }
    // $properties = ['prop1', 'prop2'];
    // if (in_array($property, $properties)){
    //   $this->$property = $value;
    // }

    // if ($property == 'prop' or $property == 'prop2'){
    //   $this->$property = $value;
    // }
  }
  
  public function __get($property){
    return $this->$property;
  }
}
