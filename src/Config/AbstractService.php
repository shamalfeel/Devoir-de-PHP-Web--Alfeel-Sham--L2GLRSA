<?php 
namespace Alfeelsham\Wallet\Config;


abstract class AbstractService{
    protected $valeur;
    protected $type;
    protected $repositoryname;
    protected $repository;
    protected function __construct(){
        //
        $this->repository=new $repositoryname();
    }
    public function ajouter(){
        return $this->repositoryname::insert($this->valeur)!=0;
    }

    public function afficher(){
        return $this->repositoryname::select();
    }
    
       

} 