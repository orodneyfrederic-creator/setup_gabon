# Informations légales à compléter avant la mise en ligne

Ces informations alimentent les mentions légales, la politique de confidentialité, les CGV, les devis et les factures (lois n°025/2021 art. 31 et n°001/2011 modifiée art. 78). Tant qu'une ligne est vide, elle n'apparaît simplement pas sur les pages.

| Information | Variable du `.env` | État |
|---|---|---|
| Forme juridique (ex. : « Entreprise individuelle », « SARL au capital de … FCFA ») | `BOUTIQUE_FORME_JURIDIQUE` | ☐ à obtenir |
| Numéro RCCM | `BOUTIQUE_RCCM` | ☑ GA-LBV-01-2021-B12-00675 |
| Numéro NIF | `BOUTIQUE_NIF` | ☑ 202101011774-V |
| Responsable de la publication (nom et prénom) | `BOUTIQUE_RESPONSABLE_PUBLICATION` | ☐ à obtenir |
| Nom de l'hébergeur | `BOUTIQUE_HEBERGEUR_NOM` | ☐ InfinityFree, à saisir lors de la mise en ligne |
| Adresse de l'hébergeur | `BOUTIQUE_HEBERGEUR_ADRESSE` | ☐ à saisir lors de la mise en ligne |
| Récépissé de déclaration à l'APDPVP (protection des données) | `BOUTIQUE_APDPVP_RECEPISSE` | ☐ à obtenir |

## Comment les renseigner

1. Remplis la ligne dans le `.env` local **et** dans le `.env` du serveur, par exemple :
   `BOUTIQUE_FORME_JURIDIQUE="Entreprise individuelle"` (les guillemets sont nécessaires dès qu'il y a des espaces).
2. En local, lance `php artisan config:clear`. Sur InfinityFree il n'y a rien à lancer : renvoie simplement le `.env` avec WinSCP.
3. Coche la ligne dans ce document.

Avant le lancement, fais relire les pages légales par un juriste.
