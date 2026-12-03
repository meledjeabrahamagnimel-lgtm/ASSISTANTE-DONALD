@props(['grand' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <img src="{{ asset('images/logo-dc-knowing.png') }}" alt="DC-KNOWING" class="{{ $grand ? 'h-10 hidden sm:block' : 'h-7 hidden sm:block lg:hidden xl:block' }} w-auto">
    <span class="w-px {{ $grand ? 'h-12 hidden sm:block' : 'h-9 hidden sm:block lg:hidden xl:block' }} bg-trait" aria-hidden="true"></span>
    <span class="inline-flex flex-col items-start leading-none">
        <span class="script {{ $grand ? 'text-5xl -mb-3' : 'text-3xl -mb-2' }} relative z-10">Donalde</span>
        <span class="wm {{ $grand ? 'text-sm' : 'text-[11px]' }} tracking-wide">Secrétaire générale</span>
    </span>
</span>
