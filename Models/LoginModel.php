<?php 
class LoginModel extends Query
{
    private $id;
    private $usuario;
    private $senha;

    public function __construct() {
        parent::__construct();
    }

    public function getUsuario($usuario,$senha)
    {
        $sql = " select 	
                    u.ID as id,
                    u.NOME as nome,
                    l.login as usuario,
                    p.id as id_perfil,
                    p.nome as perfil
                from
                    login l 
                inner join usuarios u on u.ID = l.id_usuario 
                inner join usuario_perfil up on up.usuario_id = u.ID 
                inner join perfis p on p.id = up.perfil_id  
                where 
                    l.login = '$usuario'
                    and l.senha = '$senha'
                ";
        $data = $this->select($sql);
        return $data;
    }
}