<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Управление страницами
            </h2>

            <a
                href="{{ route('admin.pages.create') }}"
                class="inline-flex items-center rounded-md
                       bg-indigo-600 px-4 py-2 text-xs
                       font-semibold uppercase tracking-widest
                       text-white hover:bg-indigo-500"
            >
                Добавить страницу
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-md bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium
                                           uppercase tracking-wider text-gray-500
                                           dark:text-gray-300"
                                >
                                    ID
                                </th>

                                <th
                                    class="px-6 py-3 text-left text-xs font-medium
                                           uppercase tracking-wider text-gray-500
                                           dark:text-gray-300"
                                >
                                    Заголовок
                                </th>

                                <th
                                    class="px-6 py-3 text-left text-xs font-medium
                                           uppercase tracking-wider text-gray-500
                                           dark:text-gray-300"
                                >
                                    Slug
                                </th>

                                <th
                                    class="px-6 py-3 text-right text-xs font-medium
                                           uppercase tracking-wider text-gray-500
                                           dark:text-gray-300"
                                >
                                    Действия
                                </th>
                            </tr>
                        </thead>

                        <tbody
                            class="divide-y divide-gray-200 bg-white
                                   dark:divide-gray-700 dark:bg-gray-800"
                        >
                            @forelse ($pages as $page)
                                <tr>
                                    <td
                                        class="whitespace-nowrap px-6 py-4
                                               text-sm text-gray-900 dark:text-gray-100"
                                    >
                                        {{ $page->id }}
                                    </td>

                                    <td
                                        class="px-6 py-4 text-sm text-gray-900
                                               dark:text-gray-100"
                                    >
                                        {{ $page->title }}
                                    </td>

                                    <td
                                        class="px-6 py-4 text-sm text-gray-500
                                               dark:text-gray-400"
                                    >
                                        {{ $page->slug }}
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-6 py-4
                                               text-right text-sm"
                                    >
                                        <div class="flex justify-end gap-3">
                                            <a
                                                href="{{ route('admin.pages.edit', $page) }}"
                                                class="font-medium text-indigo-600
                                                       hover:text-indigo-900
                                                       dark:text-indigo-400"
                                            >
                                                Изменить
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.pages.destroy', $page) }}"
                                                onsubmit="return confirm('Удалить эту страницу?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="font-medium text-red-600
                                                           hover:text-red-900
                                                           dark:text-red-400"
                                                >
                                                    Удалить
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="4"
                                        class="px-6 py-8 text-center text-sm
                                               text-gray-500 dark:text-gray-400"
                                    >
                                        Страниц пока нет.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $pages->links() }}
            </div>
        </div>
    </div>
</x-app-layout>