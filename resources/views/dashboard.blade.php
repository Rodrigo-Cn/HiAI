<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Vote the questions') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mt-8 space-y-6">
                @forelse ($questions as $question)
                    <x-item-question :question="$question" :dashboard=true />
                @empty
                    <p class="rounded-lg bg-white p-6 text-center text-gray-600 shadow-sm dark:bg-gray-800 dark:text-gray-300">
                        Ainda não há questões cadastradas.
                    </p>
                @endforelse

                {{ $questions->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
