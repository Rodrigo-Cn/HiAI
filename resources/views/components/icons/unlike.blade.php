@props([
    'unlikes' => 0
])
<button type="submit" aria-label="Não curtir questão" class="inline-flex items-center gap-2 rounded-full p-2 text-red-600 transition hover:bg-red-50 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 dark:text-red-400 dark:hover:bg-red-900/30 dark:hover:text-red-300">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
        viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M17 14V2h3a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-3Z"/>
        <path d="m17 14-5 8a3 3 0 0 1-3-3v-5H4.72a2 2 0 0 1-1.96-2.4l1.4-7A3 3 0 0 1 7.1 2H17"/>
    </svg>
    <span>{{ $unlikes }}</span>
</button>
