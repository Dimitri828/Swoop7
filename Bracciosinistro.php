<?php
abstract class BraccioSinistro{
    abstract public function magic();
}


class Laser extends BraccioSinistro{
    public function magic(){
        echo"Ti divido a metà \n";
    }
}
class Missili extends BraccioSinistro{
    public function magic(){
        echo" Manco a capodanno \n";
    }
}
class Esplosione extends BraccioSinistro{
    public function magic(){
        echo" Ti porterò con me \n";
    }
}