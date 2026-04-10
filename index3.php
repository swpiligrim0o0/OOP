<?php
class ClassName{
    public $property1;
    public $property2;
    public function __construct($property1,$property2){
        $this->property1=$property1;
        $this->property2=$property2;
    }
    public function method(){
        return "The value of property1 is ".$this->property1." and the value of property2 is ".$this->property2;
    }
}
$object1=new ClassName("Value1","Value2");
echo $object1->method();
?>