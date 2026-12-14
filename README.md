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

## Modif en direct : ajouter un champ « Entreprise » obligatoire au formulaire

**Étape 1** : dans `src/Form/CvDownloadFormType.php`, coller ce bloc juste après le bloc du champ email (après son `])`) :

```php
            ->add('entreprise', TextType::class, [
                'label' => 'Entreprise',
                'constraints' => [new Assert\NotBlank(message: 'Veuillez saisir votre entreprise')],
            ])
```

**Étape 2** : dans `templates/cv/form.html.twig`, ajouter cette ligne sous `{{ form_row(form.email) }}` :

```twig
                    {{ form_row(form.entreprise) }}
```

**Étape 3, la démo** : rafraîchir la page « Télécharger mon CV ». Champ Entreprise vide : le téléchargement est refusé. Champ rempli : le CV se télécharge.

**À dire** :
- « Dans le form type, je définis le champ entreprise, avec son label et sa contrainte NotBlank qui le rend obligatoire. »
- « Dans le template, je l'affiche avec form_row(form.entreprise). »
- « Il y a une double vérification : le navigateur bloque grâce à l'attribut required, et le serveur revérifie avec NotBlank. »

Si ça bug : vérifier que `entreprise` est écrit pareil aux 2 endroits, puis `php bin/console cache:clear`.

## Pages

- `/` : accueil (en anglais)
- `/galerie` : loisirs, container "Learn more" (en anglais)
- `/cv` : CV
- `/portfolio` : e-portfolio de compétences (une AC par compétence : RT1, RT2, RT3)
- `/telecharger-cv` : formulaire pour télécharger le CV en PDF ou Word
