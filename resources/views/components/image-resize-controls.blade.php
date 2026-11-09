<div class="form-group">
    <label for="imagem">Escolha uma Imagem (JPG, PNG, GIF, WEBP)</label>
    <div class="custom-file">
        <x-file-upload id="imagem" name="imagem" accept=".jpg,.jpeg,.png,.gif,.webp" required class="custom-file-input" :show-accepted-types="false" />
        <label class="custom-file-label" for="imagem">Selecionar arquivo</label>
    </div>
    <small id="nomeArquivoSelecionado" class="form-text text-muted mt-2 d-none">Nenhum arquivo selecionado</small>
</div>

<div class="form-group">
    <label for="largura">Largura</label>
    <div class="input-group">
        <input type="number" class="form-control" id="largura" name="largura" min="10" value="1200" required>
        <div class="input-group-append"><span class="input-group-text">px</span></div>
    </div>
    <input type="range" class="custom-range mt-2" id="larguraRange" min="10" max="5000" value="1200">
</div>

<div class="form-group">
    <label for="altura">Altura</label>
    <div class="input-group">
        <input type="number" class="form-control" id="altura" name="altura" min="10" value="900" required>
        <div class="input-group-append"><span class="input-group-text">px</span></div>
    </div>
    <input type="range" class="custom-range mt-2" id="alturaRange" min="10" max="5000" value="900">
</div>

<div class="alert alert-light border mb-0">
    <strong>Dimensão atual:</strong>
    <span id="dimensaoAtual" class="text-primary font-weight-bold">1200 × 900 px</span>
</div>
