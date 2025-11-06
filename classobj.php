<?php 

namespace app/Payments;

// class field{
//     public $amount = 0;
//     public $tax = 0 ;
    
//     function __constructer(){
        
//     }
// }

class Payments{
    public float $amount;
    public float $tax;

    function __constructer(){
        $this->amount =15;
    }
}