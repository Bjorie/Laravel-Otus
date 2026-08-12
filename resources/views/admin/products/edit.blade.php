<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Редактирование товара
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form
                        method="POST"
                        action="{{ route('admin.products.update', $product) }}"
                    >
                        @csrf
                        @method('PUT')

                        @include('admin.products._form')

                        <div class="mt-6 flex items-center gap-4">
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-md
                                       bg-indigo-600 px-4 py-2 text-xs
                                       font-semibold uppercase tracking-widest
                                       text-white hover:bg-indigo-500"
                            >
                                Сохранить
                            </button>

                            <a
                                href="{{ route('admin.products.index') }}"
                                class="text-sm text-gray-600 hover:text-gray-900
                                       dark:text-gray-400 dark:hover:text-gray-100"
                            >
                                Отмена
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>