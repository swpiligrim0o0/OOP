<?php 
class Warehouse{
    private $total_items=500;
    public function gettotal($total_items){
        return $total_items;
    }
}
$miqdor=new Warehouse();
echo $miqdor->gettotal(500);
?>