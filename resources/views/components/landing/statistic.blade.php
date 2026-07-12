@props([
    'value' => '0',
    'label' => '',
    'suffix' => '+',
])

<div class="text-center" data-aos="fade-up">
    <div
        class="font-display text-4xl md:text-5xl font-bold text-gradient mb-2"
        data-counter="{{ $value }}"
        data-suffix="{{ $suffix }}"
    >
        0{{ $suffix }}
    </div>
    <p class="text-muted text-sm md:text-base">{{ $label }}</p>
</div>
