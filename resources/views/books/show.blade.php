@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
        @if($book->cover_image)
        <div class="mb-6">
            <img src="{{ asset('storage/' . $book->cover_image) }}" 
                alt="Book Cover"
                class="w-80 h-auto rounded-lg shadow-md">
        </div>
    @endif
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Title: {{ $book->title }}</h1>
    </div>
    <div class="flex justify-between items-center mb-6"> 
        <h3 class="text-xl font-bold text-gray-900">Author: {{ $book->author->name }}</h3>
    </div>

    <div class="flex justify-between items-center mb-6"> 
        <h3 class="text-xl font-bold text-gray-900">ISBN No: {{ $book->isbn }}</h3>
    </div>


    

    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <p class="text-gray-500 text-sm mb-4">
            Created on {{ $book->created_at->format('F d, Y') }} at {{ $book->created_at->format('g:i A') }}
            @if ($book->created_at->ne($book->updated_at))
            | Updated on {{ $book->updated_at->format('F d, Y') }} at {{ $book->updated_at->format('g:i A') }}
            @endif
        </p>

        <div class="prose max-w-none">
            {!! nl2br(e($book->description)) !!}
        </div>
    </div>

    <a href="{{ route('books.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
        ← Back to Posts
    </a>
</div>
@endsection
