@props(['multiple' => false, 'name' => 'imagem'])

<div class="form-group mb-4">
    <label for="imagem" id="rotulo-imagem">{{ $multiple ? 'Escolha as imagens a comprimir' : 'Escolha a imagem a comprimir' }}</label>
    <div class="input-group custom-file-upload single-image-upload">
        <x-file-upload id="imagem" :name="$name" accept=".jpg,.jpeg,.png,.webp" :multiple="$multiple" required :show-accepted-types="false" />
        <input type="text" class="form-control form-control-falso" id="input-falso-texto" readonly placeholder="Clique para selecionar uma imagem do PC...">
        <div class="input-group-append" style="cursor: pointer;" onclick="limparArquivos()" title="Limpar">
            <span class="input-group-text bg-white text-danger">
                <i class="fa fa-trash"></i>
            </span>
        </div>
    </div>
    <small id="tamanho-info" class="text-primary font-weight-bold mt-1 d-block"></small>
</div>
