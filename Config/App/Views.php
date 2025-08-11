<?php
class Views{

    public function getView($controlador, $visualizar, $data="")
    {
        $controlador = get_class($controlador);
        if ($controlador == "Home") {
            $visualizar = "Views/".$visualizar.".php";
        }else{
            $visualizar = "Views/".$controlador."/".$visualizar.".php";
        }
        require $visualizar;
    }
}


?>