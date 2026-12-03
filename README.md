# Donalde — Secrétaire générale IA

Super-assistante de KEYMAN Constant (cabinet DC-KNOWING) : tâches, agenda, finances, plan de match, contacts, briefings quotidiens et discussion vocale, sur le web et sur mobile (PWA).

**Elle propose, vous validez** : Donalde n'envoie rien à un tiers et n'engage aucune dépense sans vous.

- Plan détaillé : [docs/PLAN.md](docs/PLAN.md)
- Cahier des charges : [docs/cahier-des-charges.md](docs/cahier-des-charges.md)
- Sécurité des données (et plan paiements) : [docs/SECURITE.md](docs/SECURITE.md)
- Déploiement sur le VPS : [docs/DEPLOIEMENT.md](docs/DEPLOIEMENT.md)
- WhatsApp (numéro API, numéro du boss, numéro du cabinet) : [docs/WHATSAPP.md](docs/WHATSAPP.md)

## Démarrer

```bash
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
cp scripts/acces.env.example scripts/acces.env   # remplir les deux accès
scripts/creer-acces.sh                            # crée super admin + administrateur
composer run dev
```

Le super administrateur active sa double authentification (menu **Sécurité**), puis renseigne les clés dans **Administration › Connexions** (chiffrées en base) ou dans `.env`.

## Modules

`Modules/` : Core, Taches, Agenda, Finances, PlanDeMatch, Contacts, Tiers (clients, fournisseurs), Assistant, Rituels, Integrations (WhatsApp, applications Flow), Administration (super admin). Chaque module s'inscrit dans les registres de Core (menu, cartes, outils de Donalde, rubriques des rapports).

## Commandes utiles

| Commande | Rôle |
| --- | --- |
| `php artisan donalde:rituel briefing` | Produire un briefing (aussi `relance`, `rapport`, `preparation`) |
| `php artisan schedule:list` | Voir les heures des rituels |
| `php artisan donalde:voix:cloner` | Cloner la voix de Donalde (ElevenLabs, consentement requis) |
| `php artisan donalde:audit:verifier` | Vérifier que le journal d'audit n'a pas été altéré |
| `php artisan test --compact` | Lancer les tests |

## Branches

Une branche par module ou chantier, nommée clairement (`module-tiers`, `securite-donnees`, `module-clonage-de-voix`…), poussée puis fusionnée dans `main` dès que le travail est terminé et testé.
