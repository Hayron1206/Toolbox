@if ($errors->any())
    <x-system-notification type="error" title="Verifique os dados informados">
        {{ implode(' ', $errors->all()) }}
    </x-system-notification>
@endif
