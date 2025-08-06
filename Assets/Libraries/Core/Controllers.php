<?php
/**
 * Se declara la clase Controllers, que es una clase genérica para manejar tanto la vista como el modelo asociado a cualquier controlador.
 */
class Controllers{
    /**
     * Estas propiedades están protegidas (protected), lo que significa que solo esta clase y sus clases hijas pueden acceder a ellas
     * $view: contendrá una instancia del sistema de vistas (normalmente para renderizar HTML).
     * $model: contendrá el modelo correspondiente (la lógica de negocio o de base de datos).
     */
    protected $view;
    protected $model;
    public function __construct(){
       // echo   " <br >Hola desde Controllers <br>";
        $this->view = new Views();
        $this->loadModel();
        /**
         * Este es el constructor. Cuando se crea una instancia de cualquier controlador que hereda de Controllers, se ejecuta est
         * Crea una nueva instancia de la clase Views y la asigna a $this->view.
         * Llama a loadModel(), que intenta cargar automáticamente el modelo asociado al controlador.
         */
    }
    public function loadModel(){
        /**
         * Aquí se genera dinámicamente el nombre del modelo asociado.
         */
        $model = get_class($this)."Model";
        $routClass = "Models/".$model.".php";
        /**
         * Genera la ruta hacia el archivo donde se espera que esté definido el modelo.
         */
        //var_dump($routClass);
        if(file_exists($routClass)){
            require_once($routClass);
            $this->model = new $model();
        }else{
            echo "No existe el archivo solicitado </br>";
        } 
        /**
         * Verifica si el archivo del modelo existe.
         * Si sí, lo incluye (require_once) y luego crea una instancia del modelo (ej. new TicketModel()), guardándola en $this->model. 
         * */  
    }
}