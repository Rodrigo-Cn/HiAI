@props(
    [
        'question',
        'dashboard' => false
    ]
)
<article class="rounded-lg bg-white p-6 text-gray-900 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:text-gray-100 dark:ring-gray-700">
    <p class="whitespace-pre-wrap break-words">{{ $question->question }}</p>
    <div class="mt-4 flex justify-end gap-3">
        @if ($dashboard)
            <x-form :route="route('questions.like', $question)" method="POST">
                <x-icons.like :likes="$question->likes" />
            </x-form>
            <x-form :route="route('questions.unlike', $question)" method="POST">
                <x-icons.unlike :unlikes="$question->unlikes" />
            </x-form>
        @else
            <a href="{{ route('questions.edit', $question) }}" aria-label="Editar pergunta">
                <x-icons.edit />
            </a>
            <x-form :route="route('questions.publish', $question)" method="PUT">
                <x-icons.publish />
            </x-form>
            <x-form :route="route('questions.archive', $question)" method="PUT">
                <x-icons.archive />
            </x-form>
            <x-form :route="route('questions.destroy', $question)" method="DELETE">
                <x-icons.delete />
            </x-form>
        @endif
    </div>
</article>
