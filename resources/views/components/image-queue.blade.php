@props([
    'variant' => 'ordered',
    'listId' => 'lista-arquivos',
    'inputId' => 'imagens',
])

@if ($variant === 'simple')
    <ul
        id="{{ $listId }}"
        class="list-group image-order-list d-none"
        data-image-queue="simple"
        data-input-id="{{ $inputId }}"
        aria-live="polite"
    ></ul>
@else
<input type="hidden" name="ordem_imagens" id="ordem_imagens" value="">

<div class="form-group mb-0">
    <div class="image-queue-tools mb-2">
        <label class="mb-0">Imagens Selecionadas na Fila:</label>
        <div class="d-flex align-items-center flex-wrap gap-2">
            <span id="resumo-arquivos" class="text-muted small">Nenhuma imagem</span>
            <button type="button" id="ordenar-arquivos" class="btn btn-sm btn-outline-secondary" title="Ordenar por nome">
                <i class="fas fa-sort-alpha-down mr-1"></i> Ordenar
            </button>
            <button type="button" id="inverter-arquivos" class="btn btn-sm btn-outline-secondary" title="Inverter ordem">
                <i class="fas fa-exchange-alt mr-1"></i> Inverter
            </button>
        </div>
    </div>
    <ul id="lista-arquivos" class="list-group shadow-sm image-order-list" style="min-height: 250px; max-height: 420px; overflow-y: auto;">
        <li class="list-group-item text-muted text-center bg-light mt-4" style="border: none;">Nenhuma imagem selecionada ainda.</li>
    </ul>
</div>
@endif
