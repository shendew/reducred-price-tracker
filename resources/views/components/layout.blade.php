<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body>
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Success!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    <nav class="w-full h-18 bg-red-200 shadow-md px-4">
        <header class="w-full h-full flex items-center justify-between">
            <h1 class="text-2xl font-bold">URL Price Tracker</h1>
            <a href="{{ route('profile',Auth::user()->id) }}"><x-tni-user/></a>
        </header>
    </nav>
    <div class="w-2/3 mx-auto my-5">
        {{ $slot }}
    </div>
</body>
</html>