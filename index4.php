<?php 
class Student{
    public $name;
    public $age;
    public function __construct($name,$age){
        $this->name=$name;
        $this->age=$age;
    }
    public function getinfo(){
        return "The name of the student is ".$this->name." and his age is ".$this->age;
    }
}
$student1=new Student("Ali",20);
echo $student1->getinfo();
?>