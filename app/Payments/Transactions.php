<?php

namespace App\Payments;

class Transactions{
    // public float $amount =13;
    public string $description;

    public function __construct( public float $amount,  string $description){
        // echo $this->amount =15;
        // var_dump($amount);
        $this->description = "first transaction";
    }
}