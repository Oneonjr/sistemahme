<?php include "Views/Templates/header.php"; ?>
<div class="app-title">
    <div>
        <h1><i class="fa fa-dashboard"></i> Emprestimos</h1>
    </div>
</div>
<button class="btn btn-primary mb-2" onclick="frmEmprestimo()"><i class="fa fa-plus"></i></button>
<div class="tile">
    <div class="tile-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped mt-4" id="tblEmprestimo">
                <thead class="thead-dark">
                    <tr>
                        <th>Id</th>
                        <th>Equipamento</th>
                        <th>Colaborador</th>
                        <th>Emprestado</th>
                        <th>devolucao</th>
                        <th>Qtd</th>
                        <th>Observação</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div id="Emprestimo" class="modal fade" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="title">Emprestar Equipamento</h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="frmEmprestimo" onsubmit="registroEmprestimo(event)">
                    <div class="form-group">
                        <label for="equipamento">Equipamentos</label><br>
                        <select id="equipamento" class="form-control equipamento" name="equipamento" onchange="verificarEquipamento()" required style="width: 100%;">

                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-9">
                            <div class="form-group">
                                <label for="colaborador">Colaborador</label><br>
                                <select name="colaborador" id="colaborador" class="form-control colaborador" required style="width: 100%;">

                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="quantidade">Qtd</label>
                                <input id="quantidade" class="form-control" min="1" type="number" name="quantidade" min="1" required onkeyup="verificarEquipamento()">
                                <strong id="msg_error"></strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="data_emprestimo">Dia do emprestimo</label>
                                <input id="data_emprestimo" class="form-control" type="date" name="data_emprestimo" value="<?php echo date("Y-m-d"); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6" style="display: none;">
                            <div class="form-group">
                                <label for="data_devolucao">Data da Devolução</label>
                                <input id="data_devolucao" class="form-control" type="date" name="data_devolucao" value="<?php echo date("Y-m-d"); ?>" >
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="observacao">Observação</label>
                        <textarea id="observacao" class="form-control" placeholder="observacao" name="observacao" rows="3"></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit" id="btnAccion">Emprestar</button>
                    <button class="btn btn-danger" type="button" data-dismiss="modal">Cancelar</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "Views/Templates/footer.php"; ?>