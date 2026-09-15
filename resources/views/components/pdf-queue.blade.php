<div id="acoesMultiSelecao" class="d-none mb-3">
    <label class="custom-control custom-checkbox mr-3 d-inline-block">
        <input type="checkbox" id="selecionarTodos" class="custom-control-input">
        <span class="custom-control-label">Selecionar todos</span>
    </label>
    <button type="button" id="btnExcluirSelecionados" class="btn btn-outline-danger btn-sm">
        <i class="fa fa-trash mr-1"></i> Excluir selecionados
    </button>
</div>

<ul id="listaFicheiros" class="list-group mb-4 d-none pdf-order-list"></ul>

<div id="barraProgresso" class="d-none mb-4">
    <p class="text-center mb-1 text-muted text-sm font-weight-bold">
        <i class="fas fa-spinner fa-spin mr-1"></i> A processar e a unir os PDFs...
    </p>
    <div class="progress progress-sm">
        <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
    </div>
</div>
