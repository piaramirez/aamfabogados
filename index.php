<?php
/**
 * Este script es normalmente el index.php principal que se ejecuta gracias al .htaccess. 
 * Aquí es donde se lee la URL y se determina    qué controlador, método y parámetros usar. Todo esto para que funcione tu estructura MVC.
 * Ahora te recomiendo que primero vayas a los archivos que estan en las riutras de require_once
 */

require_once("config/globals.php");
require_once("helpers/helpers.php");
    /**
     * Creamos la función para recibir los parámetros de la URL
    */
    $url = !empty($_GET['url']) ? $_GET['url'] : 'Home/Home';
    /**
     * $url obtiene lo que viene de la url, hay una condición ternaria, velo asi
     * Si existe y no está vacía la variable $_GET['url'], usa ese valor; si no, usa 'home/home' como valor por defecto
     */
    $arrUrl = explode("/", $url);
    /**
     * $arrUrl(array url) =  Separa la cadena $url en partes cada vez que encuentre una barra /, y guarda esas partes en un arreglo llamado $arrUrl
     * explode() es una función de PHP que convierte una cadena en un array, usando un separador.
     * explode(separador, cadena);
     */
    $controller = $arrUrl[0];
    $metodo = isset($arrUrl[1]) ? $arrUrl[1] : $controller;
    $submetodo = isset($arrUrl[2]) ? $arrUrl[2] : "";
    $parametros = [];
    /**
     * Es medio extenso lo siguiente, pero ahí va
     * $controller = Toma la primera parte de la URL y la guarda como el nombre del controlador.
     * $metodo = es una condicion tenaria, que se entiende Si existe un segundo valor en la URL, úsalo como el método (función que se va a ejecutar). Si no existe, usa el mismo nombre del controlador como método.
     * $submetodo=  Se entiende de una manera similar, lee la condición tenaria Si existe una tercera parte en la URL, la guarda como un sub-método o un parámetro adicional. Si no, deja vacío ("").
     * $parametro =  Inicializa una variable como arreglo vacío, para guardar cualquier parámetro extra que venga en la URL (a partir de la cuarta posición en adelante).
     */
    if (isset($arrUrl[3])) {
        $parametros = array_slice($arrUrl, 3);
    } elseif (isset($arrUrl[2]) && !$submetodo) {
        $parametros = array_slice($arrUrl, 2);
    }
    $parametros = implode(',', $parametros);
    // Si tienes dudas puedes descomentarlo para que te imprima los valores. Haz pruebas, no desanimes, perro!
        
    //echo "Controlador: $controller<br>";
    //echo "Método: $metodo<br>";
    //echo "Sub-método: $submetodo<br>";
    //echo "Parámetros: $parametros<br>";
    //echo $class;
    
    require_once("Assets/Libraries/Core/Autoload.php");
    require_once("Assets/Libraries/Core/Load.php");



?>