@props([
    'id' => 'area-progresso',
    'barId' => 'barra-progresso',
    'textId' => 'texto-progresso',
    'theme' => 'primary',
    'label' => 'A processar...',
])

<div id="{{ $id }}" class="form-group d-none mt-3">
    <label class="text-{{ $theme }}"><i class="fa fa-spinner fa-spin mr-1"></i> {{ $label }}</label>
    <div class="progress" style="height: 20px;">
        <div id="{{ $barId }}" class="progress-bar progress-bar-striped progress-bar-animated bg-{{ $theme }}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
            <span id="{{ $textId }}" class="font-weight-bold" style="font-size: 12px;">0%</span>
        </div>
    </div>
</div>
