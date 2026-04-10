<?php 
class Garden{
    public $name;
    public $color;
    public function __construct($name,$color){
        $this->name=$name;
        $this->color=$color;
    }
    public function getinfo(){
        return "The name of the flower is ".$this->name." and its color is ".$this->color;
    }
}
$flower1=new Garden("Rose","Red");
echo $flower1->getinfo();
?>