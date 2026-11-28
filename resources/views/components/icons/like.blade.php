@props([
    'likes' => 0
])
<button type="submit" aria-label="Curtir questão" class="inline-flex items-center gap-2 rounded-full p-2 text-emerald-600 transition hover:bg-emerald-50 hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:text-emerald-400 dark:hover:bg-emerald-900/30 dark:hover:text-emerald-300">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
        viewBox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M7 10v12H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h3Z"/>
        <path d="M7 10 12 2a3 3 0 0 1 3 3v5h4.28a2 2 0 0 1 1.96 2.4l-1.4 7A3 3 0 0 1 16.9 22H7"/>
    </svg>
    <span>{{ $likes }}</span>
</button>
