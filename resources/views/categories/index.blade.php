@extends('layouts.bookApp')

@section('content')

<div class="max-w-6xl mx-auto py-10">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Category List
        </h1>

        <a href="{{ route('categories.create') }}"
           class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
            Add category
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
        <table class="min-w-full border-collapse">

            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left">ID</th>
                    <th class="px-6 py-3 text-left">Name</th>
                    <th class="px-6 py-3 text-left">Created At</th>
                    <th class="px-6 py-3 text-left">Updated At</th>
                    <th class="px-6 py-3 text-center">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @foreach($categories as $category)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $category->id }}</td>
                        <td class="px-6 py-4">{{ $category->name }}</td>
                        <td class="px-6 py-4">{{ $category->created_at }}</td>
                        <td class="px-6 py-4">{{ $category->updated_at }}</td>

                        <td class="px-6 py-4 text-center flex justify-center gap-3">

                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="bg-blue-500 text-white px-4 py-1 rounded hover:bg-blue-600">
                                Edit
                            </a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="bg-gray-500 text-red-600 px-4 py-1 rounded hover:bg-red-600">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $categories->links() }}
    </div>

</div>

@endsection
