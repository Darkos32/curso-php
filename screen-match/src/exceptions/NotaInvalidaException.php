<?php
namespace src\exceptions;
class NotaInvalidaException extends \InvalidArgumentException{
    public function __construct(){
        parent::__construct("Notas devem ser entre 0 e 10");
    }
}