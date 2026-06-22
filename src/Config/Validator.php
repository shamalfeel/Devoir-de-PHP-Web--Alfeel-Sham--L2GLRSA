<?php 
namespace Alfeelsham\Wallet\Config;

class Validator{
   private static  array $errors=[];
    public static function validate(array $data,array $rules,string $service):array{
        $errors=[];
        foreach($rules as $donnee=>$fieldrules){
            $value=$data[$donnee]?? null;
            foreach($fieldrules as $rule){
                if ($rule=="required" && empty(trim($value))) $errors[$donnee]="{$donnee} est obligatoire";
                if ($rule=="unique") {
                    $class = $service;
                    if($class::getInstance()->isUnique($value)!=null) $errors[$donnee]="{$donnee} existe deja!";
                    }
                 if ($rule == "positive") {

                if ((float)$value <= 0) {
                    $errors[$donnee] =
                        "{$donnee} doit être positif";
                }

            }
                        if ($rule=="exists") {

                $class = $service;

                if($class::getInstance()->exists($value)==null){
                    $errors[$donnee]="{$donnee} n'existe pas";
                }
            }
            }
        }
        return $errors;
    }
  
    
    public static function getErrors():array{
    return self::$errors;
   }
   

}