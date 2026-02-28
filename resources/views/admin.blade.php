@extends('layouts.bookApp')

@section('content')

<div class="max-w-7xl mx-auto py-8 px-4 flex gap-8">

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
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-indigo-700">
                Search
            </button>

        </form>
        <div class="my-12 items-center mb-6">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('books.create') }}"
                       class="w-full bg-blue-600 text-black px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                        + Add New Book
                    </a>
                @endif
            @endauth
        </div>
        <div class="my-12 items-center mb-6">
            @auth
                @if(auth()->user()->role === 'admin')
                   <a href="{{ route('authors.index') }}"
                       class="w-full bg-blue-600 text-black px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                        Authors
                    </a>
                @endif
            @endauth
        </div>
        <div class="my-12 items-center mb-6">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('categories.index') }}"
                       class="w-full bg-blue-600 text-black px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                        Categories
                    </a>
                @endif
            @endauth
        </div>

    </div>


    {{-- Main Content --}}
    <div class="w-3/4">

        {{-- Page Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">All Books</h1>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        {{-- Book List --}}
        @if ($books->count())
            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($books as $book)
                    <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">Current Image:</p>
                            <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                class="w-40 rounded shadow">
                        </div>

                        <h2 class="text-xl font-bold text-gray-900 mb-2">
                            <a href="{{ route('books.show', $book) }}" class="hover:underline">
                                Title: {{ $book->title }}
                            </a>
                        </h2>

                        <h3 class="text-lg font-semibold mb-2">
                            ISBN No: {{ $book->isbn }}
                        </h3>

                        <h3 class="text-sm text-gray-600 mb-2">
                            Cover Image: {{ $book->cover_image }}
                        </h3>

                        <p class="text-gray-500 text-sm mb-4">
                            Created on {{ $book->created_at->format('F d, Y') }}
                        </p>

                        <p class="text-gray-600 mb-4">
                            {{ \Illuminate\Support\Str::limit($book->description, 120) }}
                        </p>

                        <div class="flex gap-4">

                            <a href="{{ route('books.show', $book) }}"
                               class="text-blue-600 hover:text-blue-800 font-semibold">
                                View
                            </a>

                            @auth
                                @if(auth()->user()->role === 'admin')

                                    <a href="{{ route('books.edit', $book) }}"
                                       class="text-green-600 hover:text-green-800 font-semibold">
                                        Edit
                                    </a>

                                    <form action="{{ route('books.destroy', $book) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-semibold">
                                            Delete
                                        </button>
                                    </form>

                                @endif
                            @endauth

                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $books->withQueryString()->links() }}
            </div>

        @else
            <div class="text-center py-12">
                <p class="text-gray-500 text-lg">No books found.</p>
            </div>
        @endif

    </div>

</div>

@endsection