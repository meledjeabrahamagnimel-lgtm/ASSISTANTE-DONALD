@props(['surtitre' => null, 'titre', 'sous' => null])
<div {{ $attributes->merge(['class' => 'flex flex-wrap items-end justify-between gap-4 mb-6']) }}>
    <div class="min-w-0">
        @if($surtitre)<p class="micro mb-2">{{ $surtitre }}</p>@endif
        <h1 class="text-3xl md:text-4xl">{{ $titre }}</h1>
        @if($sous)<p class="muted mt-2 max-w-2xl">{{ $sous }}</p>@endif
    </div>
    @isset($actions)<div class="flex flex-wrap gap-2">{{ $actions }}</div>@endisset
</div>
