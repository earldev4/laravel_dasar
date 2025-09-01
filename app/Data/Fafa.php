<?php

namespace App\Data;

class Fafa
{

    public Fufu $fufu;
    public function __construct(Fufu $fufu){
        $this->fufu = $fufu;
    }

    public function Fafa(){
        return $this->fufu->Fufu() . " and Fafa";
    }
}