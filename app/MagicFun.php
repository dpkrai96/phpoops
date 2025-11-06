<?php
namespace App;
class MagicFun{
   
    const amount = 12;
    private $data = [];
    function __construct(public string $rating, public string $description){
       return $this->$description;
    }
 
    static function getAmount(){
        return static::amount.PHP_EOL;
    }
    public function checkCall(){
        return $this;
    }
    function __destruct(){
        echo "desructer is called for rating app".PHP_EOL;
    }

    function __get($key){
        echo "get is called for rating app".PHP_EOL;
        return $this->data[$key].PHP_EOL;
    }
    function __set($key, $value){
        // $this->data[$key] = [$value];
        echo "set is called for rating app".PHP_EOL;
        return $value.PHP_EOL;
    }
    
    function __isset($key){
         echo "isset is called for rating app".PHP_EOL;
    }
    function __unset($key){
        echo "unset is called for rating app".PHP_EOL;
    }    
    function __call($func, $var){
        echo "call is called for rarting app".PHP_EOL;
    }

    static function __callStatic($func1, $var1){
        echo "call static is called for rarting app".PHP_EOL;
    }
    function __invoke(){
        echo "invoke is called for rating app".PHP_EOL;
    }

    function __toString(){
        echo "toString is called for rating app".PHP_EOL;
    }
    
    function __serialize(){
        echo "serialize is called for rating app".PHP_EOL;
    }

    function __sleep(){
        echo "sleep is called for rating app".PHP_EOL;
    }

    function __wakeup(){
        echo "wakeup is called for rating app".PHP_EOL;
    }

    function __clone(){
        echo "clone is called for rating app".PHP_EOL;
    }

    static function __set_state($key){

    }
}