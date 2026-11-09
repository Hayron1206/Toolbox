@props([
    'name',
    'label',
    'options',
    'description' => 'Quanto maior a compressão, menor tende a ser o arquivo e maior pode ser a perda de qualidade.',
])

<fieldset class="form-group mt-4">
    <legend class="h6 font-weight-bold">{{ $label }}</legend>
    <div class="opcoes-formato btn-group btn-group-toggle d-flex flex-wrap" data-toggle="buttons">
        @foreach ($options as $value => $optionLabel)
            <label class="btn btn-outline-danger {{ old($name, array_key_first($options)) === $value ? 'active' : '' }}">
                <input
                    type="radio"
                    id="{{ $name }}-{{ $value }}"
                    name="{{ $name }}"
                    value="{{ $value }}"
                    @checked(old($name, array_key_first($options)) === $value)
                    required
                >
                {{ $optionLabel }}
            </label>
        @endforeach
    </div>
    <small class="form-text text-muted"><i class="fas fa-info-circle mr-1"></i>{{ $description }}</small>
</fieldset>
