<?php
class Date{
  public $year;
  public $month;
  public $day;

  public function __get($property){
    if ($property == 'weekDay'){
      return date('l', mktime(0, 0, 0, $this->month, $this->day, $this->year));
    }
  }
}