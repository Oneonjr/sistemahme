<?php 
class Login extends Controller
{
    public function __construct() {
        session_start();
        parent::__construct();
    }

    public function validar()
    {
        $email = strClean($_POST['email']);
        $senha = strClean($_POST['senha']);
        if (empty($email) || empty($senha)) {
            $msg = array('msg' => 'Todos os campos são requeridos', 'icono' => 'warning');
        }else{
            // $hash = hash("SHA256", $clave);
            $data = $this->model->getUsuario($email, $senha);
            if ($data) {
                $_SESSION['id_usuario'] = $data['id'];
                $_SESSION['usuario'] = $data['usuario'];
                $_SESSION['nome'] = $data['nome'];
                $_SESSION['id_perfil'] = $data['id_perfil'];
                $_SESSION['perfil'] = $data['perfil'];
                $_SESSION['ativo'] = true;
                $msg = array('msg' => 'Efetuando login..', 'icone' => 'success');
            }else{
                $msg = array('msg' => 'Email ou Senha incorreta', 'icone' => 'danger');
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function logout() {
        session_start();
        $_SESSION = []; // limpa variáveis de sessão
    
        session_destroy(); // remove o arquivo de sessão no servidor
        header("Location: " . base_url );
        exit;
    }
    
}
