<?php
class TradeMarketing extends Controller
{

    public function index()
    {
        if (empty($_SESSION['ativo'])) {
            header("location: " . base_url);
        }

        // $dados['lojas_concluidas'] = $this->model->getLojasConcluidas()['lojas_concluidas'];
        $dados = $this->model->produtosAuditados();
        
        $this->views->getView($this, "index",$dados);
    }
    
}
