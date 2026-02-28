@extends('layouts.bookApp')

@section('content')

<div class="max-w-4xl mx-auto py-10">

    <h1 class="text-3xl font-bold mb-8 text-gray-800">
        Add New Author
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

    <div class="bg-white shadow-lg rounded-2xl p-8">

        <form action="{{ route('authors.store') }}" method="POST">
            @csrf

            {{-- Author Name --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">
                    Author Name
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring focus:ring-indigo-200"
                       placeholder="Enter author name">
            </div>

            {{-- Bio --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">
                    Bio
                </label>
                <textarea name="bio"
                          rows="4"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring focus:ring-indigo-200"
                          placeholder="Write short biography">{{ old('bio') }}</textarea>
            </div>

            {{-- Buttons --}}
            <div class="flex justify-end gap-4">

                <a href="{{ route('authors.index') }}"
                   class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                    Save Author
                </button>

            </div>

        </form>

    </div>

</div>

@endsection