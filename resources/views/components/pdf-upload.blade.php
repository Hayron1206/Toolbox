<x-adminlte-input-file id="pdfFiles" name="pdfs[]" label="Selecione os PDFs" placeholder="Escolher ficheiros..."
    legend="Procurar" multiple accept=".pdf">
    <x-slot name="prependSlot">
        <div class="input-group-text bg-danger">
            <i class="fas fa-upload"></i>
        </div>
    </x-slot>
</x-adminlte-input-file>

<div class="alert alert-light border mb-3">
    <i class="fas fa-arrows-alt mr-2 text-danger"></i>
    Arraste os arquivos para reorganizar a ordem antes de unir.
</div>
