<div class="form-group mb-4">
    <label for="imagem">Escolha a Imagem a Comprimir</label>
    <div class="input-group custom-file-upload single-image-upload">
        <input type="file" id="imagem" name="imagem" accept=".jpg,.jpeg,.png,.webp" required>
        <input type="text" class="form-control form-control-falso" id="input-falso-texto" readonly placeholder="Clique para selecionar uma imagem do PC...">
        <div class="input-group-append" style="cursor: pointer;" onclick="limparArquivos()" title="Limpar">
            <span class="input-group-text bg-white text-danger">
                <i class="fa fa-trash"></i>
            </span>
        </div>
    </div>
    <small id="tamanho-info" class="text-primary font-weight-bold mt-1 d-block"></small>
</div>
