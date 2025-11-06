<?php
require_once './vendor/autoload.php';

// echo "hello world";

//

use App\Payments\Transactions;
use App\MagicFun;

$obj = new Transactions(11, "Description...");

$obj->amount = 10;
echo $obj->amount. PHP_EOL;


$magicFun = new MagicFun(4.5, "Good...");
$magicFun();

// var_dump($magicFun->rating);
// var_dump(MagicFun::getAmount());
echo $magicFun->runTest('calling');
echo MagicFun::getAmount1('calling static');
// var_dump($magicFun->checkCall());
// $magicFun->checkCall();
// $magicFun->toString();
// var_dump($magicFun->set('count', 3));
echo $magicFun->count =3;
echo $magicFun->count;
// var_dump($magicFun->__toString());
// var_dump($magicFun);
unset($magicFun);
