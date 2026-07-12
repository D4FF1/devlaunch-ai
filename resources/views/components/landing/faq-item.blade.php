@props([
    'question' => '',
    'answer' => '',
    'index' => 0,
])

<div
    x-data="{ open: {{ $index === 0 ? 'true' : 'false' }} }"
    class="glass rounded-2xl overflow-hidden transition-all duration-300"
    :class="open && 'ring-1 ring-primary/20'"
>
    <button
        type="button"
        @click="open = !open"
        class="flex w-full items-center justify-between gap-4 p-6 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-inset"
        :aria-expanded="open"
    >
        <span class="font-display font-medium pr-4">{{ $question }}</span>
        <i
            data-lucide="chevron-down"
            class="h-5 w-5 text-muted shrink-0 transition-transform duration-300"
            :class="open && 'rotate-180'"
        ></i>
    </button>
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="px-6 pb-6"
        x-cloak
    >
        <p class="text-sm text-muted leading-relaxed">{{ $answer }}</p>
    </div>
</div>
