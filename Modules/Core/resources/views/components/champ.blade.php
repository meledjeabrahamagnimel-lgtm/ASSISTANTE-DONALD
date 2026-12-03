@props(['nom', 'libelle', 'type' => 'text', 'valeur' => null, 'aide' => null, 'options' => null, 'requis' => false])
@php($erreur = $errors->first($nom))
<label class="champ">
    <span class="etiquette">{{ $libelle }}@unless($requis) <span class="font-medium muted">(facultatif)</span>@endunless</span>
    @if($options !== null)
        <select name="{{ $nom }}" {{ $attributes->merge(['class' => 'saisie'.($erreur ? ' erreur' : '')]) }} @required($requis)>
            @foreach($options as $cle => $texte)
                <option value="{{ $cle }}" @selected((string) old($nom, $valeur) === (string) $cle)>{{ $texte }}</option>
            @endforeach
        </select>
    @elseif($type === 'textarea')
        <textarea name="{{ $nom }}" {{ $attributes->merge(['class' => 'saisie'.($erreur ? ' erreur' : '')]) }} @required($requis)>{{ old($nom, $valeur) }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $nom }}" value="{{ $type === 'password' ? '' : old($nom, $valeur) }}" {{ $attributes->merge(['class' => 'saisie'.($erreur ? ' erreur' : '')]) }} @required($requis)>
    @endif
    @if($erreur)<span class="aide erreur">{{ $erreur }}</span>@elseif($aide)<span class="aide">{{ $aide }}</span>@endif
</label>
