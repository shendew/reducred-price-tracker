<x-layout>
    <h2 class="text-2xl font-bold">Welcome</h2>

    <form action="{{ route('url.create') }}" method="get">
        <button type="submit">Create a New URL</button>
    </form>


    @foreach ($urls as $url)
        <x-u-card :url='$url' />
    @endforeach
</x-layout>