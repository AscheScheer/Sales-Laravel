@php($title = $brand->exists ? 'Edit brand' : 'Add brand')
<x-layout :title="$title">
    <form method="post" class="panel editor stack" action="{{ $brand->exists ? route('brands.update',$brand) : route('brands.store') }}">
        @csrf
        @if($brand->exists) @method('put') @endif
        <h1>{{ $title }}</h1>
        <label>Brand name<input required name="name" maxlength="60" value="{{ old('name',$brand->name) }}" placeholder="Enter a brand name"></label>
        <label>Brand color<input type="color" name="color" value="{{ old('color',$brand->color ?? '#345eff') }}"></label>
        <div class="actions">
            <a class="btn" href="{{ route('brands.index') }}">Cancel</a>
            <button class="btn primary">Save brand</button>
        </div>
    </form>
</x-layout>
