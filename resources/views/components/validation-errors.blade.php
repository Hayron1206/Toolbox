@if ($errors->any())
    <x-adminlte-alert theme="danger" title="Atenção!" dismissable>
        @foreach ($errors->all() as $error)
            <p class="mb-0">{{ $error }}</p>
        @endforeach
    </x-adminlte-alert>
@endif
