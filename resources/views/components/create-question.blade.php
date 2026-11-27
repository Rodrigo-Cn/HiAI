<div class="space-y-4">
    <form action="{{ route('questions.store') }}" method="POST" class="space-y-4">
        @csrf

        <label for="question" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sua questão</label>
        <textarea
            id="question"
            name="question"
            rows="4"
            required
            minlength="5"
            maxlength="255"
            placeholder="Digite sua questão..."
            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 dark:placeholder-gray-400"
        >{{ old('question') }}</textarea>

        @error('question')
            <p role="alert" class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror

        <div class="mt-4 flex justify-end">
            <x-primary-button>
                Criar questão
            </x-primary-button>
        </div>
    </form>
</div>
