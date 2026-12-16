<x-layouts.admin title="Categories - Admin">
    <div>
        <h1 class="text-2xl font-black text-gray-900">Categories</h1>
        <p class="text-sm text-gray-500 mt-1">Create and update the categories used to organize products.</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-2xl p-4">
            <p class="font-bold text-red-900 mb-2">Please fix the following errors:</p>
            <ul class="space-y-1 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
        <h2 class="font-bold text-gray-900 mb-4">Add Category</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Name</label>
                <input id="name" name="name" value="{{ old('name') }}" required maxlength="255" class="w-full p-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label for="slug" class="block text-sm font-semibold text-gray-700 mb-2">Slug</label>
                <input id="slug" name="slug" value="{{ old('slug') }}" required maxlength="255" placeholder="fruits-vegetables" class="w-full p-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label for="icon" class="block text-sm font-semibold text-gray-700 mb-2">Icon class <span class="font-normal text-gray-400">(optional)</span></label>
                <input id="icon" name="icon" value="{{ old('icon') }}" maxlength="255" placeholder="fa-carrot" class="w-full p-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <button type="submit" class="bg-primary hover:bg-secondary text-white font-bold px-5 py-3 rounded-xl transition">Add Category</button>
        </form>
    </section>

    <section class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs text-gray-400 uppercase">
                <tr>
                    <th class="p-4">Name</th>
                    <th class="p-4">Slug</th>
                    <th class="p-4">Icon</th>
                    <th class="p-4">Products</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-4 font-bold text-gray-900">{{ $category->name }}</td>
                        <td class="p-4 text-gray-600">{{ $category->slug }}</td>
                        <td class="p-4 text-gray-600">{{ $category->icon ?: '—' }}</td>
                        <td class="p-4 text-gray-600">{{ $category->products_count }}</td>
                        <td class="p-4">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-primary hover:text-secondary font-semibold">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline-flex items-center gap-2 ml-3" onsubmit="return confirm('Delete this category? Products in it will be moved to the selected category.');">
                                @csrf
                                @method('DELETE')
                                @if ($category->products_count > 0)
                                    @if ($categories->count() > 1)
                                        <label for="replacement-category-{{ $category->id }}" class="sr-only">Move products to</label>
                                        <select id="replacement-category-{{ $category->id }}" name="replacement_category_id" required class="border border-gray-200 rounded-lg p-2 text-xs">
                                            <option value="">Move {{ $category->products_count }} products to...</option>
                                            @foreach ($categories as $replacementCategory)
                                                @if ($replacementCategory->id !== $category->id)
                                                    <option value="{{ $replacementCategory->id }}">{{ $replacementCategory->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Delete</button>
                                    @else
                                        <span class="text-xs text-gray-500">Add another category before deleting this one.</span>
                                    @endif
                                @else
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Delete</button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500">No categories yet. Add one above.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-layouts.admin>
