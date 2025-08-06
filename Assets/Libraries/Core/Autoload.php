<?php
/**
 * Creamos el método para mandar a llamar los archivos de la carpeta Core
 */
    spl_autoload_register(function($class){
    /**
     * Es una función nativa de PHP que te permite cargar automáticamente las clases cuando se usan, sin necesidad de hacer require o include manualmente.
     */
        if(file_exists("Assets/Libraries/Core/".$class.".php")){
            //echo "Auytoload:  ".$class."<br>";
            require_once("Assets/Libraries/Core/".$class.".php");

        }else{
           // echo"nada, w en autoload";
        }
    });