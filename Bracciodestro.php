<?php
abstract class BraccioDestro{
    abstract public function attack();
}

class Schiaffo extends BraccioDestro{
    public function attack(){
        echo"Ti faccio girare la testa \n";
    }
}

class Pugno extends BraccioDestro{
    public function attack(){
        echo"Ti divido dalla vita \n";
    }
}

class Presa extends BraccioDestro{
    public function attack(){
        echo"Ti svito come una caffettiera \n";
    }
}
