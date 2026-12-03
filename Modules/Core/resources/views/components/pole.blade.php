@props(['pole'])
@php($pole = $pole instanceof \Modules\Core\Enums\Pole ? $pole : \Modules\Core\Enums\Pole::tryFrom((string) $pole))
@if($pole)
    <span {{ $attributes->merge(['class' => 'pole '.$pole->pastille()]) }}>{{ $pole->court() }}</span>
@endif
