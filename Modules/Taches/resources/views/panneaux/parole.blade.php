<section class="carte p-5 apparait">
    <p class="micro">Parole tenue · 7 derniers jours</p>
    <div class="flex items-center gap-5 mt-4">
        <div class="anneau or" style="--p: {{ $taux }}; --sz: 104px"><b>{{ $taux }}</b></div>
        <div class="text-sm">
            <p><span class="chiffre text-lg">{{ $tenus }}</span> engagements tenus</p>
            <p class="muted">sur {{ $pris }} pris cette semaine</p>
            <p class="mt-2 font-semibold">{{ $taux >= 80 ? 'Belle constance. Continuez.' : ($taux >= 50 ? 'Tenez les petites promesses.' : 'Allégez le plan : moins, mais tenu.') }}</p>
        </div>
    </div>
</section>
