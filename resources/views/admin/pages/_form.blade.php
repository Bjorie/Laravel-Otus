<div class="space-y-6">
    <div>
        <label
            for="title"
            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
        >
            Заголовок
        </label>

        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $page->title ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500
                   dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
            required
        >

        @error('title')
            <p class="mt-2 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
        <label
            for="slug"
            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
        >
            Slug
        </label>

        <input
            id="slug"
            name="slug"
            type="text"
            value="{{ old('slug', $page->slug ?? '') }}"
            placeholder="about-us"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500
                   dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
            required
        >

        <p class="mt-1 text-sm text-gray-500">
            Уникальная часть адреса страницы, например: about-us
        </p>

        @error('slug')
            <p class="mt-2 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
        <label
            for="content"
            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
        >
            Содержимое
        </label>

        <textarea
            id="content"
            name="content"
            rows="10"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500
                   dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
        >{{ old('content', $page->content ?? '') }}</textarea>

        @error('content')
            <p class="mt-2 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror
    </div>
</div>