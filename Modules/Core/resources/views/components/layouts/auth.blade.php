@props(['titre'])
@php
    $messages = [
        ['heure' => '07:00', 'etiquette' => 'Briefing', 'pole' => 'pole-cabinet', 'texte' => 'Bonjour Constant. 3 priorités aujourd’hui : dépôt de la déclaration TVA de SIB avant 12 h, revue du rapport d’audit Akwaba, réunion des responsables à 18 h.'],
        ['heure' => '11:00', 'etiquette' => 'Relance', 'pole' => 'pole-finances', 'texte' => 'La facture de 1 500 000 FCFA du Groupe Akwaba est échue depuis 12 jours. J’ai préparé la relance WhatsApp : je vous l’ouvre ?'],
        ['heure' => '15:00', 'etiquette' => 'Agenda', 'pole' => 'pole-eglise', 'texte' => 'Conflit évité : le rendez-vous client tombait pendant le culte de 19 h. Je propose jeudi 10 h, libre dans vos deux agendas.'],
        ['heure' => '18:30', 'etiquette' => 'Rapport', 'pole' => 'pole-famille', 'texte' => '8 engagements tenus sur 9. Trésorerie cabinet : 4,2 M FCFA. Demain : anniversaire de votre fille, le cadeau est sur la liste.'],
    ];
@endphp
<x-core::layouts.base :titre="$titre">
<div class="min-h-screen grid lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)]">

    {{-- Vitrine : qui est Donalde --}}
    <section class="vitrine-connexion hidden lg:flex flex-col justify-between gap-10 px-12 xl:px-16 py-12 relative overflow-hidden">
        <div class="relative flex items-center justify-between gap-6">
            <img src="{{ asset('images/logo-dc-knowing.png') }}" alt="DC-KNOWING — The bespoke partner" class="h-16 xl:h-20 w-auto">
            <span class="badge b-noir"><x-core::icone nom="bouclier" taille="14" class="text-or" /> Espace privé</span>
        </div>

        <div class="relative">
            <p class="micro text-or-brun">Secrétaire générale IA de KEYMAN Constant</p>
            <h1 class="script text-[96px] xl:text-[120px] leading-none mt-4 -mb-2">Donalde</h1>
            <p class="text-xl xl:text-2xl font-display font-bold mt-4 max-w-xl leading-snug">Votre cabinet, votre famille, votre Église et vos finances, tenus par une seule assistante qui n’oublie rien.</p>
            <ul class="mt-6 flex flex-wrap gap-2">
                @foreach(['Clients & missions', 'Échéances fiscales', 'Trésorerie', 'Agenda', 'Relances WhatsApp', 'Voix'] as $atout)
                    <li class="badge bg-white border border-or text-black">{{ $atout }}</li>
                @endforeach
            </ul>
        </div>

        <div class="relative grid xl:grid-cols-2 gap-3">
            @foreach($messages as $index => $message)
                <article class="message-donalde {{ $index >= 2 ? 'hidden [@media(min-height:880px)]:block' : '' }}">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="flex items-center gap-2 text-xs font-bold"><span class="pastille-d">D</span> Donalde</span>
                        <span class="pole {{ $message['pole'] }}">{{ $message['etiquette'] }} · {{ $message['heure'] }}</span>
                    </div>
                    <p class="text-sm leading-relaxed m-0">{{ $message['texte'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Formulaire --}}
    <section class="grille flex flex-col justify-center px-5 py-10 sm:px-10 xl:px-16">
        <div class="w-full max-w-[440px] mx-auto">
            <div class="lg:hidden flex flex-col items-center text-center mb-8">
                <img src="{{ asset('images/logo-dc-knowing.png') }}" alt="DC-KNOWING" class="h-14 w-auto">
                <p class="script text-7xl leading-none mt-5 -mb-1">Donalde</p>
                <p class="wm text-xs tracking-wide mt-2">Secrétaire générale IA</p>
            </div>
            <div class="carte p-7 sm:p-8 shadow-xl">
                {{ $slot }}
            </div>
            <p class="aide mt-5 flex items-center justify-center gap-2 text-center"><x-core::icone nom="bouclier" taille="14" /> Connexion chiffrée · double authentification · chaque accès est journalisé</p>
        </div>
    </section>
</div>
</x-core::layouts.base>
