<?php
require ("Bracciodestro.php");
require ("Bracciosinistro.php");
require ("Gambe.php");

trait Smartphone
{
   public function smartphone(){
    echo"Mo chiamo gli avenger\n";
   } 
}

$count=0;
class IronMan{
    public $attack;
    public $magic;
    public $move;
    use Smartphone;
    static public $count;

    public function __construct(BraccioDestro $_attack,BraccioSinistro $_magic,Gambe $_move){
        $this->attack= $_attack;
        $this->magic=$_magic;
        $this->move=$_move;
        self::$count++;
    }
    static public function ironCount(){
        echo self::$count."\n";
    }
    public function attack(){
        $this->attack->attack();
    }
     public function magic(){
        $this->magic->magic();
    }
     public function move(){
        $this->move->move();
    }
}

$ironman1= new IronMan(new Schiaffo,new Laser,new Volo );
$ironman2= new IronMan(new Pugno,new Missili,new Cammino );
$ironman3= new IronMan(new Presa ,new Esplosione,new Corro );

$ironman1->attack();
$ironman1->magic();
$ironman1->move();
$ironman1->smartphone();


$ironman2->attack();
$ironman2->magic();
$ironman2->move();
// $ironman2->smartphone();

$ironman3->attack();
$ironman3->magic();
$ironman3->move();

echo IronMan::ironCount();
// $ironman3->smartphone();

// print_r($ironman1);
// print_r($ironman2);
// print_r($ironman3);
