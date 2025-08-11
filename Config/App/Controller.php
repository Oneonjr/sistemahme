<?php
class Controller{
    protected $views, $model;
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->views = new Views();
        $this->carregarModel();
    }
    public function carregarModel()
    {
        $model = get_class($this)."Model";
        $rota = "Models/".$model.".php";
        if (file_exists($rota)) {
            require_once $rota;
            $this->model = new $model();
        }
    }
}

?>