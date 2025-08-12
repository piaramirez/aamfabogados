<?php
class Servicios extends Controllers{
    protected $view;
    public function __construct() {
        parent::__construct();
        //echo "hola desde servicios controllers";
    }
    public function servicios(){
        
        $data['tag_page'] = "Home";
        $data['page_title'] = "Pagina principal";
        $data['page_name'] = "home";
        $data['page_functions_js'] = "functions_home.js";
        $this->view->getView($this, "Servicios", $data);
    }
}