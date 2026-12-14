# SAÉ 1.04 - Site e-portfolio Symfony

Mehdi MOUMITE - BUT Réseaux & Télécommunications - IUT de Roanne

## Lancer le site (une seule ligne)

```
git clone https://github.com/Mehdi-pxl/sae104m.git && cd sae104m && composer install && symfony serve
```

Puis ouvrir http://127.0.0.1:8000

Sans la commande symfony : `php -S localhost:8000 -t public`

`&&` veut dire : la commande suivante ne se lance que si la précédente a réussi. Si une étape plante, la suite s'arrête et l'erreur reste affichée juste au-dessus.

## Si ça bloque

| Problème | À taper |
| --- | --- |
| `&&` refusé (PowerShell sur un PC Windows) | Taper les 4 commandes une par une |
| « already exists » au moment du clone (le dossier est déjà là) | `cd sae104m` puis `git pull` |
| `composer install` plante à la fin (importmap, pas d'internet) | `composer install --no-scripts` |
| Erreur de version PHP pendant `composer install` | `php -v` (il faut 8.2 ou plus), sinon `composer install --ignore-platform-reqs` |
| `symfony` : command not found | `php -S localhost:8000 -t public` |
| Port 8000 déjà pris | `symfony serve --port=8001` puis ouvrir http://127.0.0.1:8001 |
| Un serveur tourne déjà | `symfony server:stop` puis `symfony serve` |
| Page d'erreur bizarre ou modif pas prise en compte | `php bin/console cache:clear` |
| Vérifier qu'une route existe (après une modif) | `php bin/console debug:router` |

## Pages

- `/` : accueil (en anglais)
- `/galerie` : loisirs, container "Learn more" (en anglais)
- `/cv` : CV
- `/portfolio` : e-portfolio de compétences
- `/telecharger-cv` : formulaire pour télécharger le CV en PDF ou Word
