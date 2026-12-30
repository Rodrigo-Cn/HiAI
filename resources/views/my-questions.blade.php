<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('My Questions') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <x-create-question />
                </div>
            </div>
            <div class="mt-8 space-y-6">
                @forelse ($questions as $question)
                    <x-my-question :question="$question" />
                @empty
                    <p class="rounded-lg bg-white p-6 text-center text-gray-600 shadow-sm dark:bg-gray-800 dark:text-gray-300">
                        Ainda não há questões cadastradas.
                    </p>
                @endforelse
            </div>
            <section style="padding-top: 3rem;">
                @php($archivedQuestions = $archivedQuestions ?? collect())
                <h3 class="mb-6 text-lg font-semibold text-gray-800 dark:text-gray-200">
                    Questões arquivadas
                </h3>
                <div class="space-y-6">
                    @forelse ($archivedQuestions as $question)
                        <x-archived-question :question="$question" />
                    @empty
                        <p class="rounded-lg bg-white p-6 text-center text-gray-600 shadow-sm dark:bg-gray-800 dark:text-gray-300">
                            Ainda não há questões arquivadas.
                        </p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
