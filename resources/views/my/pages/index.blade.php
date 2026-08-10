<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Мои страницы
            </h2>

            <a
                href="{{ route('my.pages.create') }}"
                class="inline-flex items-center rounded-md
                       bg-gray-800 px-4 py-2 text-xs
                       font-semibold uppercase tracking-widest
                       text-white hover:bg-gray-700"
            >
                Создать страницу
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left">
                                    ID
                                </th>

                                <th class="px-6 py-3 text-left">
                                    Заголовок
                                </th>

                                <th class="px-6 py-3 text-left">
                                    Slug
                                </th>

                                <th class="px-6 py-3 text-right">
                                    Действия
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($pages as $page)
                                <tr>
                                    <td class="px-6 py-4">
                                        {{ $page->id }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $page->title }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $page->slug }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-3">

                                            <a
                                                href="{{ route('my.pages.edit', $page) }}"
                                                class="font-medium text-blue-600 underline"
                                            >
                                                Изменить
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('my.pages.destroy', $page) }}"
                                                onsubmit="return confirm('Удалить страницу?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="font-medium text-red-600 underline"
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
                                        class="px-6 py-8 text-center text-gray-500"
                                    >
                                        У вас пока нет страниц.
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