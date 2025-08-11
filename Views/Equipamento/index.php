<?php include "Views/Templates/header.php"; ?>
<div class="app-title">
    <div>
        <h1><i class="fa fa-dashboard"></i> Equipamento</h1>
    </div>
</div>
<button class="btn btn-primary mb-2" onclick="frmEquipamento()"><i class="fa fa-plus"></i></button>
<div class="row">
    <div class="col-lg-12">
        <div class="tile">
            <div class="tile-body">
                <div class="table-responsive">
                    <table class="table table-light mt-4" id="tblEquipamento">
                        <thead class="thead-dark">
                            <tr>
                                <th>Id</th>
                                <th>Nome</th>
                                <th>Marca</th>
                                <th>Quantidade</th>
                                <th>Descrição</th>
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
    </div>
</div>

<div id="novoEquipamento" class="modal fade" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="title">Registrar Equipamento</h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="frmEquipamento" class="row" onsubmit="registrarEquipamento(event)">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="nome">Nome</label>
                            <input type="hidden" id="id" name="id">
                            <input id="nome" class="form-control" type="text" name="nome" placeholder="Nome do equipamento" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="marca">Marca</label><br>
                            <input id="marca" class="form-control" type="text" name="marca" placeholder="Marca do equipamento" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="quantidade">Quantidade</label>
                            <input id="quantidade" class="form-control" type="text" name="quantidade" placeholder="Quantidade" required>
                        </div>
                    </div>
                    <!-- <div class="col-md-4">
                        <div class="form-group">
                            <label for="data_cadastro">Data de inclusão</label>
                            <input id="data_cadastro" class="form-control" type="date" name="data_cadastro" value="<?php echo date("Y-m-d"); ?>" required>
                        </div>
                    </div> -->
                    <div class="col-md-5">
                        <div class="form-group">
                            <div class="form-group">
                                <label for="descricao">Descrição</label>
                                <textarea id="descricao" class="form-control" name="descricao" rows="2" placeholder="Descrição"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <button class="btn btn-primary" type="submit" id="btnAccion">Registrar</button>
                            <button class="btn btn-danger" data-dismiss="modal" type="button">Cancelar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "Views/Templates/footer.php"; ?>