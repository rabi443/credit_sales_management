@extends('layouts.credit')

@section('content')

<div class="max-w-3xl mx-auto px-4 py-6">

    <div class="bg-white rounded-xl shadow p-6">

        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6">

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Edit Category
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Update category information and image.
                </p>
            </div>

            <a href="{{ route('credits.categories.index') }}"
               class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                Back
            </a>

        </div>

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="p-4 bg-red-100 text-red-700 rounded-lg mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- EDIT FORM --}}
        <form action="{{ route('credits.categories.update', $category->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">

            @csrf
            @method('PUT')

            {{-- CATEGORY NAME --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Category Name *
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $category->name) }}"
                       required
                       class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            {{-- DESCRIPTION --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Description
                </label>

                <textarea name="description"
                          rows="4"
                          class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">{{ old('description', $category->description) }}</textarea>
            </div>

            {{-- CURRENT CATEGORY IMAGE --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Current Category Image
                </label>

                @if($category->image_path)
                    <img id="currentImage"
                         src="{{ asset('storage/' . $category->image_path) }}"
                         alt="{{ $category->name }}"
                         class="w-36 h-36 object-cover rounded-xl border">
                @else
                    <div id="currentImage"
                         class="w-36 h-36 flex items-center justify-center bg-gray-100 rounded-xl text-5xl">
                        📦
                    </div>
                @endif
            </div>

            {{-- NEW IMAGE --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Change Category Image
                </label>

                <input type="file"
                       name="image"
                       id="categoryImage"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full border border-gray-300 rounded-lg p-2">

                <p class="text-xs text-gray-500 mt-1">
                    JPG, JPEG, PNG or WEBP. Maximum size: 5 MB.
                    Leave empty to keep the current image.
                </p>

                {{-- NEW IMAGE PREVIEW --}}
                <div id="imagePreviewContainer" class="hidden mt-4">

                    <p class="text-sm font-medium text-gray-700 mb-2">
                        New Image Preview
                    </p>

                    <img id="imagePreview"
                         src=""
                         alt="New category image preview"
                         class="w-36 h-36 object-cover rounded-xl border">

                </div>
            </div>

            {{-- ACTIVE STATUS --}}
            <div>
                <label class="inline-flex items-center gap-2">

                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                           class="rounded border-gray-300">

                    <span class="text-sm text-gray-700">
                        Active category
                    </span>

                </label>
            </div>

            {{-- BUTTONS --}}
            <div class="flex gap-3">

                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update Category
                </button>

                <a href="{{ route('credits.categories.index') }}"
                   class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('categoryImage');
    const preview = document.getElementById('imagePreview');
    const previewContainer = document.getElementById('imagePreviewContainer');

    let previewUrl = null;

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (!file) {
            previewContainer.classList.add('hidden');
            preview.src = '';
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image.');
            this.value = '';
            previewContainer.classList.add('hidden');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Image size must not exceed 5 MB.');
            this.value = '';
            previewContainer.classList.add('hidden');
            return;
        }

        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        previewContainer.classList.remove('hidden');

    });

});
</script>
@endpush
