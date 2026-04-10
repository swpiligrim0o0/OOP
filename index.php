<?php 
class Bank{
    private $total_sum=1000000;
    public function gettotal($total_sum){
        return $total_sum;
    }
}
$miqdor=new Bank();
echo $miqdor->gettotal(100000);
?>