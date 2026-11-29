@props(
    [
        'question'
    ]
)
<article class="rounded-lg bg-white p-6 text-gray-900 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:text-gray-100 dark:ring-gray-700">
    <p class="whitespace-pre-wrap break-words">{{ $question->question }}</p>
    <div class="mt-4 flex justify-end gap-3">
        <x-form :route="route('questions.like', $question)" method="POST">
            <x-icons.like :likes="$question->likes" />
        </x-form>
        <x-form :route="route('questions.unlike', $question)" method="POST">
            <x-icons.unlike :unlikes="$question->unlikes" />
        </x-form>
    </div>
</article>
