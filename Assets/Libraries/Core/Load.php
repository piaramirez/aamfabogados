<?php
/**
 * Se construye la ruta al archivo del controlador basado en el nombre que vino en la URL ($controller).
 */
$controllerFile = "controllers/".$controller.".php";
if (file_exists($controllerFile)) {
/**
 * Verifica si ese archivo PHP realmente existe. Si no, redirige al Error controller.Incluir el archivo y crear instancia 
*/
    require_once($controllerFile);
    $controllerInstance = new $controller();
    /**
     * Se incluye el archivo PHP. Se crea un nuevo objeto (instancia) de esa clase (controlador).
     */
    if ($metodo) {
        if (method_exists($controllerInstance, $metodo)) {
            $controllerInstance->{$metodo}($parametros);
           //echo "Metodo: $metodo";
           /**
            * Se verifica si $metodo (por ejemplo listar) existe dentro de ese controlad Si existe, se llama al método y se le pasan parámetros si hay.
            */
            if ($submetodo) {
                if (method_exists($controllerInstance, $submetodo)) {
                    $controllerInstance->{$submetodo}($parametros);
                    /**
                     * A veces la URL puede tener otro segmento, como productos/listar/activos, donde activos se interpreta como un submétodo. Este bloque permite invocar ese subnivel si existe. No siempre es necesario, pero está ahí como opción.
                     */
                } else {
                    require_once("controllers/Error.php");
                }
            }
        } else {
            require_once("controllers/Error.php");
        }
    }
} else {
    require_once("controllers/Error.php");
}