<div class="form-group mb-4">
    <label for="imagens">Escolha as Imagens (Selecione várias)</label>

    <div class="input-group custom-file-upload">
        <x-file-upload id="imagens" name="imagens[]" accept=".jpg,.jpeg,.png,.webp" multiple required :show-accepted-types="false" />
        <input type="text" class="form-control form-control-falso" id="input-falso-texto" readonly placeholder="Clique para selecionar imagens do PC...">

        <div class="input-group-append" style="cursor: pointer;" onclick="limparArquivos()" title="Limpar Tudo">
            <span class="input-group-text bg-white text-danger">
                <i class="fa fa-trash"></i>
            </span>
        </div>
    </div>
    <div id="mensagem-arquivos" class="small mt-2" role="status" aria-live="polite"></div>
</div>
