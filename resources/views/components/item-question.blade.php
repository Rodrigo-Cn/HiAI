@props(
    [
        'question'
    ]
)
<article class="rounded-lg bg-white p-6 text-gray-900 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:text-gray-100 dark:ring-gray-700">
    <p class="whitespace-pre-wrap break-words">{{ $question->question }}</p>
</article>
