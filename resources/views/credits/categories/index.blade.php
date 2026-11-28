@extends('layouts.credit')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6 space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Category Management
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Create and manage your product categories.
            </p>
        </div>

        <a href="{{ route('credits.products.index') }}"
           class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 text-center">
            Back to Products
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="p-4 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ADD CATEGORY --}}
    <div class="bg-white rounded-xl shadow p-5">

        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            Add New Category
        </h2>

        <form action="{{ route('credits.categories.store') }}"
              method="POST"
              class="space-y-4">

            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Category Name *
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Example: Noodles, Snacks, Drinks, Men, Women"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Description
                </label>

                <textarea name="description"
                          rows="3"
                          placeholder="Enter category description..."
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           checked
                           class="rounded border-gray-300">

                    <span class="text-sm text-gray-700">
                        Active category
                    </span>
                </label>
            </div>

            <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + Add Category
            </button>

        </form>

    </div>

    {{-- CATEGORY LIST --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="p-5 border-b">
            <h2 class="text-lg font-semibold text-gray-800">
                All Categories
            </h2>
            <p class="text-sm text-gray-500">
                Total: {{ $categories->total() }} categories
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-5 py-3">Category Name</th>
                        <th class="px-5 py-3">Description</th>
                        <th class="px-5 py-3 text-center">Products</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($categories as $category)

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $category->name }}
                            </td>

                            <td class="px-5 py-4 text-gray-500">
                                {{ $category->description ?: 'No description' }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                {{ $category->products_count }}
                            </td>

                            <td class="px-5 py-4 text-center">

                                @if($category->is_active)
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                                        Active
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs">
                                        Inactive
                                    </span>
                                @endif

                            </td>

                            <td class="px-5 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('credits.categories.edit', $category->id) }}"
                                       class="px-3 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                        Edit
                                    </a>

                                    <form action="{{ route('credits.categories.destroy', $category->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this category? Products assigned to it will remain without a category.');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-1.5 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="px-5 py-10 text-center text-gray-500">
                                No categories found. Add your first category above.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-4">
            {{ $categories->links() }}
        </div>

    </div>

</div>

@endsection