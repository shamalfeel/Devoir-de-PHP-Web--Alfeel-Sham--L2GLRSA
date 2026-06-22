<?php
namespace Alfeelsham\Wallet\Config; 
abstract class AbstractController{
     protected function render(string $view,array $data=[]){
        extract($data);
        require_once dirname(__DIR__)."/View/layout/header.php"; 
        require_once dirname(__DIR__)."/View/$view.php"; 
        
     }

    protected function __construct()
    {
    }

      public  abstract function  create():void;
      public  abstract function  form():void;
      public  abstract function  list():void;

}