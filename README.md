# Donalde — Secrétaire générale IA

Super-assistante de KEYMAN Constant (cabinet DC-KNOWING) : tâches, agenda, finances, plan de match, contacts, briefings quotidiens et discussion vocale, sur le web et sur mobile (PWA).

**Elle propose, vous validez** : Donalde n'envoie rien à un tiers et n'engage aucune dépense sans vous.

- Plan détaillé : [docs/PLAN.md](docs/PLAN.md)
- Cahier des charges : [docs/cahier-des-charges.md](docs/cahier-des-charges.md)

## Démarrer

```bash
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan donalde:proprietaire votre@email --nom="KEYMAN Constant"
composer run dev
```

Renseignez ensuite les clés dans `.env` (Claude, ElevenLabs, Google, WhatsApp, TaskFlow) ; l'écran **Connexions** montre ce qui est branché.

## Modules

`Modules/` : Core, Taches, Agenda, Finances, PlanDeMatch, Contacts, Assistant, Rituels, Integrations. Chaque module s'inscrit dans les registres de Core (menu, cartes, outils de Donalde, rubriques des rapports).

## Commandes utiles

| Commande | Rôle |
| --- | --- |
| `php artisan donalde:rituel briefing` | Produire un briefing (aussi `relance`, `rapport`, `preparation`) |
| `php artisan schedule:list` | Voir les heures des rituels |
| `php artisan donalde:voix:cloner` | Cloner la voix de Donalde (ElevenLabs, consentement requis) |
| `php artisan test --compact` | Lancer les tests |
