<div class="form-group mb-4">
    <label>1. Selecione os ficheiros PDF</label>
    <div class="area-upload" id="areaUpload">
        <x-file-upload id="pdfs" name="pdfs[]" accept=".pdf" multiple hidden :show-accepted-types="false" />
        <i class="fas fa-cloud-upload-alt"></i>
        <h5 class="text-dark font-weight-bold">Clique ou arraste os seus PDFs aqui</h5>
        <p id="nomeFicheiro" class="text-muted mb-0">Nenhum ficheiro selecionado (Máx: 20MB por PDF)</p>
    </div>
</div>
