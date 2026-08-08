<div class="space-y-6">
    <div>
        <label
            for="name"
            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
        >
            Название товара
        </label>

        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $product->name ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500
                   dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
            required
        >

        @error('name')
            <p class="mt-2 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror
    </div>

    <div>
        <label
            for="price"
            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
        >
            Цена
        </label>

        <input
            id="price"
            name="price"
            type="number"
            min="0"
            step="0.01"
            value="{{ old('price', $product->price ?? '') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                   focus:border-indigo-500 focus:ring-indigo-500
                   dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
            required
        >

        @error('price')
            <p class="mt-2 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror
    </div>
</div>