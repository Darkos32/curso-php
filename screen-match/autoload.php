<?php
spl_autoload_register(function ($className) {
    $caminho = __DIR__ ."\\" .$className . ".php";
    $caminho = str_replace("\\", DIRECTORY_SEPARATOR, $caminho);
    if(file_exists($caminho)){
        require $caminho;
    }
});