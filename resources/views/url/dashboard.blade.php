<x-layout>
    <h2 class="text-2xl font-bold">Welcome</h2>

    <a class="bg-red-200 self-end" href="{{ route('url.create') }}"><x-eos-add class="w-5 h-5"/></a>



    @foreach ($urls as $url)
        <x-u-card :url='$url' />
    @endforeach
</x-layout>