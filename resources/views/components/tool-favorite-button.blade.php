@props(['toolKey', 'favorited' => false])

<form action="{{ route($favorited ? 'favoritos.destroy' : 'favoritos.store', ['toolKey' => $toolKey]) }}" method="POST" class="tool-favorite-form">
    @csrf
    @if ($favorited)
        @method('DELETE')
    @endif
    <button type="submit"
            class="btn btn-sm btn-light shadow-sm rounded-circle tool-favorite-button"
            title="{{ $favorited ? 'Remover dos favoritos' : 'Adicionar aos favoritos' }}"
            aria-label="{{ $favorited ? 'Remover dos favoritos' : 'Adicionar aos favoritos' }}">
        <i class="{{ $favorited ? 'fas text-warning' : 'far text-muted' }} fa-star"></i>
    </button>
</form>
