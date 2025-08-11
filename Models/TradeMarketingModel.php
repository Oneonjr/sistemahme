<?php 
class TradeMarketingModel extends Query
{
    public function getLojasConcluidas()
    {
        $sql = "SELECT COUNT(DISTINCT l.ID) AS lojas_concluidas
                FROM lojas l
                WHERE EXISTS (
                    SELECT 1 
                    FROM produto p 
                    WHERE p.id_pdv = l.ID
                )
                AND NOT EXISTS (
                    SELECT 1 
                    FROM produto p 
                    WHERE p.id_pdv = l.ID
                    AND NOT EXISTS (
                        SELECT 1 
                        FROM ruptura r 
                        WHERE r.ID_PDV = l.ID 
                        AND r.ID_PRODUTO = p.nome
                    )
                    AND NOT EXISTS (
                        SELECT 1 
                        FROM rg_ocorrencia g 
                        WHERE g.ID_PDV = l.ID 
                        AND g.ID_PRODUTO = p.nome
                    )
                    AND NOT EXISTS (
                        SELECT 1 
                        FROM acompanhar a 
                        WHERE a.ID_LOJA = l.ID 
                        AND a.ID_PRODUTO = p.nome
                    )
                )";
    
        $data = $this->select($sql);
        return $data;// retorna um array com 'lojas_concluidas'
    }


    public function methodName()
    {
        $sql = "  ";

        $data = $this->select($sql);
        return $data;
    }

    
    public function produtosAuditados()
    {
        // 1. Recebe os filtros do GET
        $data_inicio = $_GET['data_inicio'] ?? '';
        $data_fim = !empty($_GET['data_fim']) ? $_GET['data_fim'] . ' 23:59:59' : '';
        $id_responsavel = $_GET['responsavel'] ?? '';

        function montaFiltro($alias, &$params, $data_inicio, $data_fim, $id_responsavel) {
            $filtro = '';
            if (!empty($data_inicio) && !empty($data_fim)) {
                $colData = ($alias === 'g' || $alias === 'rg') ? 'DATA' : 'QUANDO';
                $filtro .= " AND $alias.$colData BETWEEN :data_inicio AND :data_fim";
                $params['data_inicio'] = $data_inicio;
                $params['data_fim'] = $data_fim;
            }
            if ($id_responsavel !== '') {
                $filtro .= " AND $alias.RESPONSAVEL = :responsavel";
                $params['responsavel'] = $id_responsavel;
            }
            return $filtro;
        }

        // 2. Monta os filtros e parâmetros
        $params = [];
        $filtroA = montaFiltro('a', $params, $data_inicio, $data_fim, $id_responsavel);
        $filtroR = montaFiltro('r', $params, $data_inicio, $data_fim, $id_responsavel);
        $filtroG = montaFiltro('g', $params, $data_inicio, $data_fim, $id_responsavel);

        // 3. Query com filtros
        $sql = "
            SELECT COUNT(DISTINCT ID_PRODUTO) AS total_auditados FROM (
                SELECT a.ID_PRODUTO FROM acompanhar a WHERE a.ID_LOJA IS NOT NULL $filtroA
                UNION
                SELECT r.ID_PRODUTO FROM ruptura r WHERE r.ID_PDV IS NOT NULL $filtroR
                UNION
                SELECT g.ID_PRODUTO FROM rg_ocorrencia g WHERE g.ID_PDV IS NOT NULL $filtroG
            ) AS union_produtos
        ";


        // $sql = "  ";

        $data = $this->select($sql);
        return $data;
    }
}