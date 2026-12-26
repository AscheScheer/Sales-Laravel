@props(['model','resource','label'])
<div class="controls">
    <a class="icon-button" aria-label="Edit {{ $label }}" title="Edit" href="{{ route($resource.'.edit',$model) }}"><i data-lucide="pencil"></i></a>
    <form method="post" action="{{ route($resource.'.destroy',$model) }}" data-delete="{{ $label }}">
        @csrf @method('delete')
        <button class="icon-button" aria-label="Delete {{ $label }}" title="Delete"><i data-lucide="trash-2"></i></button>
    </form>
</div>
