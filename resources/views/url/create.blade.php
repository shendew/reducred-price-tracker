<x-layout>
    <h2>Create a New URL</h2>
    <form action="{{ route('url.store') }}" method="post">
        @csrf
        <label for="user_id">User ID:</label>
        <input type="number" id="user_id" name="user_id" required>
        <label for="url">URL:</label>
        <input type="text" id="url" name="url" required>
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
        <button type="submit">Create URL</button>
    </form>
</x-layout>