<div class="form-group mb-3">
    <label for="nome_arquivo">Nome do Ficheiro Final (Opcional)</label>
    <div class="input-group">
        <input type="text" class="form-control" id="nome_arquivo" name="nome_arquivo" placeholder="Ex: fotos_ferias">
        <div class="input-group-append">
            <span class="input-group-text text-muted">.pdf</span>
        </div>
    </div>
    <small class="text-muted">Se deixar em branco: <b>img_para_pdf.pdf</b></small>
</div>

<div class="form-group mb-3">
    <label for="margem"><i class="fa fa-arrows-v mr-2"></i>Margem da página</label>
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="fa fa-crop"></i></span>
        </div>
        <select class="form-control" id="margem" name="margem">
            <option value="pequena">Pequena</option>
            <option value="grande">Grande</option>
            <option value="nenhuma">Sem margem</option>
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="form-group mb-3">
            <label for="orientacao">Orientação</label>
            <select class="form-control" id="orientacao" name="orientacao">
                <option value="P" selected>Retrato</option>
                <option value="L">Paisagem</option>
            </select>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group mb-3">
            <label for="tamanho_pagina">Tamanho da página</label>
            <select class="form-control" id="tamanho_pagina" name="tamanho_pagina">
                <option value="A4" selected>A4</option>
                <option value="A3">A3</option>
                <option value="A5">A5</option>
                <option value="LETTER">Carta</option>
                <option value="LEGAL">Legal</option>
                <option value="personalizada">Personalizada</option>
            </select>
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group mb-3">
            <label for="qualidade">Qualidade</label>
            <select class="form-control" id="qualidade" name="qualidade">
                <option value="alta">Alta</option>
                <option value="media" selected>Média</option>
                <option value="baixa">Baixa</option>
            </select>
        </div>
    </div>
</div>

<div id="custom-page-size" class="row" style="display: none;">
    <div class="col-md-6">
        <div class="form-group">
            <label for="largura_pagina">Largura (mm)</label>
            <input type="number" class="form-control" id="largura_pagina" name="largura_pagina" min="100" max="2000" value="210">
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="altura_pagina">Altura (mm)</label>
            <input type="number" class="form-control" id="altura_pagina" name="altura_pagina" min="100" max="2000" value="297">
        </div>
    </div>
</div>
