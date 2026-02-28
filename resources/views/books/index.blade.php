@extends('layouts.bookApp')

@section('content')

<div class="flex gap-8 mx-12 my-6">

    {{-- Sidebar Filter --}}
    <div class="w-1/4 bg-white p-6 rounded-lg shadow-md h-fit">

        <h2 class="text-xl font-bold mb-4">Filter Books</h2>

        <form method="GET" action="{{ route('books.index') }}">

            {{-- Category --}}
            <div class="mb-4">
                <label class="block mb-2 font-semibold">Category</label>
                <select name="category" class="w-full border rounded-lg px-3 py-2">
                    <option value="">All</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Author --}}
            <div class="mb-4">
                <label class="block mb-2 font-semibold">Author</label>
                <select name="author" class="w-full border rounded-lg px-3 py-2">
                    <option value="">All</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}"
                            {{ request('author') == $author->id ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-black py-2 rounded-lg hover:bg-indigo-700">
                Search
            </button>

        </form>
    </div>

    {{-- Books Grid --}}
    <div class="w-3/4">

        @if ($books->count())
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-2">
                @foreach ($books as $book)
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">Cover Image:</p>
                            <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                class="w-40 rounded shadow">
                        </div>
                        <h2 class="text-xl font-bold mb-2">
                            <a href="{{ route('books.show', $book) }}">
                                {{ $book->title }}
                            </a>
                        </h2>

                        <p class="text-gray-600 mb-3">
                            {{ Str::limit($book->description, 120) }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Category: {{ $book->category->name ?? '' }}
                        </p>

                        <p class="text-sm text-gray-500 mb-3">
                            Author: {{ $book->author->name ?? '' }}
                        </p>

                        <a href="{{ route('books.show', $book) }}"
                           class="text-blue-600 font-semibold">
                            View Details
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $books->links() }}
            </div>

        @else
            <p>No books found.</p>
        @endif

    </div>

</div>

@endsection