@props(['icone' => 'donalde', 'texte'])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center gap-2 py-10 px-4 text-center']) }}>
    <span class="grid place-items-center w-12 h-12 rounded-2xl bg-or border border-black"><x-core::icone :nom="$icone" /></span>
    <p class="muted text-sm max-w-xs">{{ $texte }}</p>
    {{ $slot }}
</div>
