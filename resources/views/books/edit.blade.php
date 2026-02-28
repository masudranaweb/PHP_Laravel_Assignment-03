@extends('layouts.bookApp')

@section('content')

<div class="max-w-4xl mx-auto py-10">
    
    <h1 class="text-3xl font-bold mb-8 text-gray-800">
        Edit Book
    </h1>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-md rounded-2xl p-8">
        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Title</label>
                <input type="text" name="title"
                    value="{{ old('title', $book->title) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring focus:ring-indigo-200">
            </div>

            {{-- ISBN --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">ISBN</label>
                <input type="text" name="isbn"
                    value="{{ old('isbn', $book->isbn) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring focus:ring-indigo-200">
            </div>

            {{-- Category --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Category</label>
                <select name="category_id"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring focus:ring-indigo-200">
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Author --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Author</label>
                <select name="author_id"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring focus:ring-indigo-200">
                    <option value="">Select Author</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}"
                            {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Current Cover Image --}}
            @if ($book->cover_image)
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Current Cover</label>
                    <img src="{{ asset('storage/'.$book->cover_image) }}"
     class="w-40 rounded-lg shadow">
                </div>
            @endif





            {{-- New Cover Image --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Change Cover Image</label>
                <input type="file" name="cover_image"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2">
            </div>

            {{-- Description --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring focus:ring-indigo-200">{{ old('description', $book->description) }}</textarea>
            </div>

            {{-- Published Date --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Published Date</label>
                <input type="date" name="published_at"
                    value="{{ old('published_at', $book->published_at) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring focus:ring-indigo-200">
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-4">
                <a href="{{ route('admin') }}"
                   class="bg-gray-500 text-black px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-blue-600 text-black px-6 py-2 rounded-lg hover:bg-gray-700 transition">
                    Update Book
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
