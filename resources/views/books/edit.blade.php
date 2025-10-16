<h1>Edit Book</h1>

<form method="POST" action="{{ route('books.update', $book) }}">
    @csrf
    @method('PUT')

    <label for="title">Title:</label>
    <input 
        type="text" 
        name="title" 
        id="title" 
        value="{{ old('title', $book->title) }}" 
        required
        class="border p-2"
    >

    @error('title')
        <div class="text-red-500">{{ $message }}</div>
    @enderror

    <button type="submit" class="mt-2 bg-blue-500 text-white px-4 py-2">Update Book</button>
</form>

<a href="{{ route('books.show', $book) }}">← View Book</a>