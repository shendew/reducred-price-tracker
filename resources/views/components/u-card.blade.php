@props(['url'])
<div class="p-4 rounded-lg shadow-md flex justify-between items-center">
    {{ $slot }}
    <div class="">
        <h3 class="text-base font-semibold text-xl mb-2">{{ $url->name }}</h3>
        <p class="text-gray-500 text-sm">{{ $url->url }}</p>
    </div>
    <div class="flex flex-col items-end">
        <div class="text-lg font-bold">Rs:{{$url->price}}</div>
        <div class="text-sm text-gray-500">Old Price Rs: {{ $url->previous_price }}</div>
    </div>
</div>