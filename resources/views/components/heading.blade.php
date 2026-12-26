@props(['title','description'])
<div class="heading">
    <div><h1>{{ $title }}</h1><p>{{ $description }}</p></div>
    <div class="actions">{{ $slot }}</div>
</div>
