<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редактирование страницы
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form
                        method="POST"
                        action="{{ route('my.pages.update', $page) }}"
                    >
                        @csrf
                        @method('PUT')

                        @include('admin.pages._form')

                        <div class="mt-6 flex items-center gap-4">
                            <x-primary-button>
                                Сохранить
                            </x-primary-button>

                            <a
                                href="{{ route('my.pages.index') }}"
                                class="text-gray-700 underline"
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