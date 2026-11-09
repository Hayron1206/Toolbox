@extends('layouts.toolbox')

@section('title', 'Conversor de Imagens')

@section('content_header')
    <x-tool-header
        icon="fas fa-exchange-alt"
        title="Conversor de Imagens"
        description="Converta imagens individualmente ou em lote para formatos populares."
        color="warning"
    />
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <x-validation-errors />

            <x-tool-card title="Selecione os arquivos e configure a conversão" icon="fas fa-file-image" theme="warning" padding="p-4">
                <form
                    action="{{ route('ferramentas.imagem.conversor_imagem.post') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="form-conversor-imagem"
                >
                    @csrf

                    <div class="form-group mb-4">
                        <label for="imagem">Imagens para converter</label>
                        <div class="custom-file">
                            <x-file-upload
                                id="imagem"
                                name="imagens[]"
                                accept=".jpg,.jpeg,.png,.gif,.webp,.bmp,.avif"
                                multiple
                                required
                                class="custom-file-input"
                                :show-accepted-types="false"
                            />
                            <label class="custom-file-label" for="imagem">Selecione uma ou mais imagens...</label>
                        </div>
                        <small class="form-text text-muted">Formatos aceitos: JPG, PNG, GIF, WEBP, BMP e AVIF. Máximo de 20 arquivos, com até 10 MB cada.</small>
                        <x-image-queue variant="simple" list-id="lista-arquivos-conversor" input-id="imagem" />
                    </div>

                    <x-adminlte-select name="formato_destino" label="Formato de saída">
                        <option value="jpeg" @selected(old('formato_destino', 'jpeg') === 'jpeg')>JPG</option>
                        <option value="png" @selected(old('formato_destino') === 'png')>PNG</option>
                        <option value="webp" @selected(old('formato_destino') === 'webp')>WEBP</option>
                        <option value="gif" @selected(old('formato_destino') === 'gif')>GIF</option>
                        <option value="bmp" @selected(old('formato_destino') === 'bmp')>BMP</option>
                        <option value="avif" @selected(old('formato_destino') === 'avif')>AVIF</option>
                    </x-adminlte-select>

                    <fieldset class="form-group">
                        <legend class="col-form-label pt-0 font-weight-bold">Qualidade do arquivo convertido</legend>
                        <div class="custom-control custom-radio mb-2">
                            <input class="custom-control-input" type="radio" id="qualidade-alta" name="qualidade" value="alta" @checked(old('qualidade', 'equilibrada') === 'alta') required>
                            <label class="custom-control-label" for="qualidade-alta">Alta — prioriza a qualidade, com arquivos geralmente maiores.</label>
                        </div>
                        <div class="custom-control custom-radio mb-2">
                            <input class="custom-control-input" type="radio" id="qualidade-equilibrada" name="qualidade" value="equilibrada" @checked(old('qualidade', 'equilibrada') === 'equilibrada') required>
                            <label class="custom-control-label" for="qualidade-equilibrada">Equilibrada — combina boa qualidade e tamanho moderado.</label>
                        </div>
                        <div class="custom-control custom-radio mb-2">
                            <input class="custom-control-input" type="radio" id="qualidade-compacta" name="qualidade" value="compacta" @checked(old('qualidade') === 'compacta') required>
                            <label class="custom-control-label" for="qualidade-compacta">Compacta — reduz mais o tamanho, podendo diminuir a qualidade.</label>
                        </div>
                        <small class="form-text text-muted">O perfil afeta principalmente JPG, WEBP, AVIF e a paleta de cores do PNG. GIF e BMP não usam compressão com perda.</small>
                    </fieldset>

                    <x-adminlte-input
                        name="nome_arquivo"
                        label="Nome do arquivo de saída (opcional)"
                        placeholder="imagens_convertidas"
                        value="{{ old('nome_arquivo') }}"
                    />
                    <small class="form-text text-muted mb-3">A extensão será adicionada automaticamente. Em conversões em lote, este será o nome do arquivo ZIP.</small>

                    <div class="d-flex justify-content-center mt-4">
                        <button type="submit" class="btn btn-warning btn-lg px-5 shadow-sm">
                            <i class="fas fa-exchange-alt mr-2" aria-hidden="true"></i>
                            Converter imagens
                        </button>
                    </div>
                </form>
            </x-tool-card>
        </div>
    </div>
@stop

@section('plugins.BsCustomFileInput', true)

@section('js')
    @vite('resources/js/app.js')
@stop
