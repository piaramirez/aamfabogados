<?php
class Quienes_Somos extends Controllers{
    protected $view;
    public function __construct() {
        parent::__construct();
        //echo "hola desde quienes somos controllers";
    }
    public function quienes_somos(){
        
        $data['tag_page'] = "Home";
        $data['page_title'] = "Pagina principal";
        $data['page_name'] = "home";
        $data['page_functions_js'] = "functions_home.js";
        $this->view->getView($this, "Quienes_Somos", $data);
    }
}