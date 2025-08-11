<?php 
class Configuracao extends Controller
{
    public function error()
    {
        $this->views->getView($this, "error");
    }

    public function index()
    {
        $this->views->getView($this, "index");
    }

    public function perfil()
    {
        if ($_SESSION['id_perfil'] === 2) {
            header("location: ".base_url. "TradeMarketing");
        }

        $this->views->getView($this, "index");
    }
}