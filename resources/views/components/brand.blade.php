@props(['brand'])
<span class="brand"><span class="badge" style="--accent: {{ $brand->color }}">{{ str($brand->name)->substr(0,1)->upper() }}</span>{{ $brand->name }}</span>
