<?php
class Views{
    /**
     * Este método recibe tres parámetros:
     * $controller: instancia del controlador que llama a la vista.
     * $view: el nombre del archivo de la vista que se desea cargar (sin la extensión .php).
     * $data: opcional, puede usarse para pasar información a la vista.
     */
    public function getView($controller, $view, $data=""){
        echo $controller;
        $controller = get_class($controller);
        /**
         * Usa get_class() para obtener el nombre de la clase del controlador, por ejemplo "Usuarios" si estás usando un controlador Usuarios.
         */
       //var_dump($controller ."w");
        if($controller == "Home"){
            $view = "view/".$view.".php";
            //echo "esta es la vista:".$view." </br>";
        }else if($controller == "Contactos"){
            $view = "view/".$view.".php";
            //echo $view;
        }else if($controller == "Quienes_Somos"){
            $view = "view/".$view.".php";
            //echo $view;
        }else if($controller == "Servicios"){
            $view = "view/".$view.".php";
            //echo $view;
        }else{
            $view = "view/".$controller."/".$view.".php";
        }

        require_once($view); 
    }
  
}