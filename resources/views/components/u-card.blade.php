@props(['url'])
<div class="p-4 rounded-lg shadow-md flex justify-between">
    {{ $slot }}
    <div class="">
        <h3>{{ $url->name }}</h3>
        <p>{{ $url->url }}</p>
    </div>
    <div class="">
        <div class="">Price:{{$url->price}}</div>
        <div class="text-sm text-gray-500">Previous Price: {{ $url->previous_price }}</div>
    </div>
</div>