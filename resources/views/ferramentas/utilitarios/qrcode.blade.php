@extends('layouts.toolbox')

@section('title', 'Gerador de QR Code')

@section('content_header')
    <x-tool-header
        icon="fas fa-qrcode"
        title="Gerador de QR Code"
        description="Crie um QR Code a partir de um texto ou link."
        color="primary"
    />
@stop

@section('content')
    <div class="row">
        <div class="col-lg-7">
            @if (session('error'))
                <x-system-notification type="error" title="Não foi possível gerar o QR Code" :message="session('error')" />
            @endif
            <x-validation-errors />

            <x-tool-card title="Conteúdo e opções" icon="fas fa-sliders-h">
                <form
                    action="{{ route('ferramentas.utilitarios.qrcode.post') }}"
                    data-preview-url="{{ route('ferramentas.utilitarios.qrcode.preview') }}"
                    method="POST"
                    id="form-qrcode"
                >
                    @csrf

                    <x-adminlte-textarea
                        name="conteudo"
                        label="Texto ou link"
                        rows="4"
                        placeholder="Digite ou cole o conteúdo que deseja transformar em QR Code..."
                        maxlength="2000"
                        required
                    >{{ old('conteudo') }}</x-adminlte-textarea>
                    <small class="form-text text-muted mb-3">
                        Para uma imagem, informe o link público dela. O QR Code guardará esse endereço.
                    </small>

                    <div class="form-row">
                        <div class="col-md-6">
                            <x-adminlte-input
                                id="largura"
                                name="largura"
                                type="number"
                                label="Largura"
                                min="100"
                                max="1200"
                                value="{{ old('largura', 300) }}"
                                required
                            />
                        </div>
                        <div class="col-md-6">
                            <x-adminlte-input
                                id="altura"
                                name="altura"
                                type="number"
                                label="Altura"
                                min="100"
                                max="1200"
                                value="{{ old('altura', 300) }}"
                                required
                            />
                        </div>
                    </div>
                    <small class="form-text text-muted mb-3">Use largura e altura iguais para manter o QR Code quadrado e facilitar a leitura.</small>

                    <fieldset class="form-group mt-3">
                        <legend class="col-form-label pt-0">Fundo do QR Code</legend>
                        <div class="d-flex flex-wrap">
                            <div class="custom-control custom-radio mr-4 mb-2">
                                <input
                                    class="custom-control-input"
                                    type="radio"
                                    id="qrcode-com-fundo"
                                    name="fundo"
                                    value="com_fundo"
                                    @checked(old('fundo', 'com_fundo') === 'com_fundo')
                                    required
                                >
                                <label class="custom-control-label" for="qrcode-com-fundo">Com fundo branco</label>
                            </div>
                            <div class="custom-control custom-radio mb-2">
                                <input
                                    class="custom-control-input"
                                    type="radio"
                                    id="qrcode-sem-fundo"
                                    name="fundo"
                                    value="sem_fundo"
                                    @checked(old('fundo') === 'sem_fundo')
                                >
                                <label class="custom-control-label" for="qrcode-sem-fundo">Sem fundo (transparente)</label>
                            </div>
                        </div>
                    </fieldset>

                    <x-adminlte-input
                        name="nome_arquivo"
                        type="text"
                        label="Nome do arquivo (opcional)"
                        maxlength="100"
                        value="{{ old('nome_arquivo') }}"
                        placeholder="meu_qrcode"
                    />
                    <small class="form-text text-muted mb-3">A extensão PNG ou SVG será adicionada automaticamente.</small>

                    <x-adminlte-select name="formato" label="Formato do arquivo">
                        <option value="png" @selected(old('formato', 'png') === 'png')>PNG</option>
                        <option value="svg" @selected(old('formato') === 'svg')>SVG</option>
                    </x-adminlte-select>

                    <div class="d-flex justify-content-center mt-3">
                        <x-adminlte-button
                            type="submit"
                            label="Gerar QR Code"
                            theme="primary"
                            icon="fas fa-qrcode"
                            class="btn-lg px-4"
                        />
                    </div>
                </form>
            </x-tool-card>
        </div>

        <div class="col-lg-5">
            <x-tool-card title="Pré-visualização" icon="far fa-image">
                <div class="border rounded bg-light d-flex flex-column align-items-center justify-content-center text-center p-4" style="min-height: 280px;">
                    <img id="qrcode-preview" class="img-fluid d-none" alt="Pré-visualização do QR Code" style="max-width: 300px; max-height: 300px;">
                    <div id="qrcode-preview-placeholder">
                        <i class="fas fa-qrcode fa-4x text-muted mb-3" aria-hidden="true"></i>
                        <p class="text-muted mb-0">Digite um texto ou link para ver a prévia do QR Code.</p>
                    </div>
                    <p id="qrcode-preview-error" class="text-danger small mt-3 mb-0 d-none" role="status"></p>
                </div>
            </x-tool-card>
        </div>
    </div>
@stop

@section('js')
    <script>
        (() => {
            const form = document.getElementById('form-qrcode');
            const content = form?.querySelector('[name="conteudo"]');
            const width = form?.querySelector('[name="largura"]');
            const height = form?.querySelector('[name="altura"]');
            const backgrounds = form?.querySelectorAll('[name="fundo"]');
            const image = document.getElementById('qrcode-preview');
            const placeholder = document.getElementById('qrcode-preview-placeholder');
            const error = document.getElementById('qrcode-preview-error');

            if (!form || !content || !width || !height || !backgrounds?.length || !image || !placeholder || !error) return;

            let debounce;
            let requestController;
            let previewUrl;

            const hidePreview = () => {
                image.classList.add('d-none');
                placeholder.classList.remove('d-none');
                error.classList.add('d-none');
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            };

            const updatePreview = () => {
                clearTimeout(debounce);
                debounce = setTimeout(async () => {
                    if (!content.value.trim() || !width.value || !height.value) {
                        hidePreview();
                        return;
                    }

                    requestController?.abort();
                    requestController = new AbortController();
                    const formData = new FormData(form);

                    try {
                        const response = await fetch(form.dataset.previewUrl, {
                            method: 'POST',
                            headers: { Accept: 'application/json, image/svg+xml' },
                            body: formData,
                            signal: requestController.signal,
                        });

                        if (!response.ok) throw new Error('Não foi possível gerar a pré-visualização.');

                        const nextPreviewUrl = URL.createObjectURL(await response.blob());
                        if (previewUrl) URL.revokeObjectURL(previewUrl);
                        previewUrl = nextPreviewUrl;
                        image.src = previewUrl;
                        image.classList.remove('d-none');
                        placeholder.classList.add('d-none');
                        error.classList.add('d-none');
                    } catch (exception) {
                        if (exception.name === 'AbortError') return;
                        image.classList.add('d-none');
                        error.textContent = exception.message;
                        error.classList.remove('d-none');
                    }
                }, 250);
            };

            [content, width, height].forEach((field) => {
                field.addEventListener('input', updatePreview);
                field.addEventListener('change', updatePreview);
            });
            backgrounds.forEach((radio) => radio.addEventListener('change', updatePreview));

            updatePreview();
        })();
    </script>
@stop

