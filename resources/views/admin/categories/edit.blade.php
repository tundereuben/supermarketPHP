<x-layouts.admin title="Edit Category - Admin">
    <div class="max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-black text-gray-900">Edit Category</h1>
            <p class="text-sm text-gray-500 mt-1">Updating the name or slug also updates how this category is displayed across the store.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-2xl p-4">
                <p class="font-bold text-red-900 mb-2">Please fix the following errors:</p>
                <ul class="space-y-1 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Name</label>
                <input id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="255" class="w-full p-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                @error('name')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="slug" class="block text-sm font-semibold text-gray-700 mb-2">Slug</label>
                <input id="slug" name="slug" value="{{ old('slug', $category->slug) }}" required maxlength="255" class="w-full p-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                @error('slug')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="icon" class="block text-sm font-semibold text-gray-700 mb-2">Icon class <span class="font-normal text-gray-400">(optional)</span></label>
                <input id="icon" name="icon" value="{{ old('icon', $category->icon) }}" maxlength="255" placeholder="fa-carrot" class="w-full p-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                @error('icon')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4 pt-4 border-t">
                <button type="submit" class="flex-1 bg-primary hover:bg-secondary text-white font-bold px-6 py-3 rounded-xl transition">Save Changes</button>
                <a href="{{ route('admin.categories.index') }}" class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-900 font-bold px-6 py-3 rounded-xl transition">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
