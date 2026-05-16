<?php
abstract class Gambe{
    abstract public function move();
}
class Volo extends Gambe{
    public function move(){
        echo" Sembrate tante formichine \n";
    }
}
class Cammino extends Gambe{
    public function move(){
        echo" Sono un pò stanchino \n";
    }
}
class Corro extends Gambe{
    public function move(){
        echo" Grazie alla tantrum \n";
    }
}