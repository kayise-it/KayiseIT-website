<x-app-layout>
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 py-6">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h1 class="text-lg font-semibold text-gray-900">Add a blog category</h1>
            <p class="mt-1 text-sm text-gray-500">Each name becomes its own category.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-md bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('dashboard.blogs.categories.store') }}" method="POST" class="mt-6">
                @csrf
                <label for="category_name" class="block text-sm font-medium text-gray-700">Category name</label>
                <input id="category_name" type="text" name="category_name[]" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                <div class="mt-6 flex items-center gap-3">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                        Save
                    </button>
                    <a href="{{ route('dashboard.blogs.categories') }}" class="text-sm text-gray-600 hover:text-gray-900">Back to categories</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
