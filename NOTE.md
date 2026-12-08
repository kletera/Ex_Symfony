| Fichier | Élément à identifier |
| --- | --- |
| `src/Controller/Admin/DashboardController.php` | Préfixes des routes du dashboard et menu utilisateur |
| `src/Controller/Admin/UserCrudController.php` | Entité gérée, champs configurés, présence de `onlyWhenCreating()` |
| `src/Entity/User.php` | Attribut contenant le mot de passe et ses méthodes d'accès |
| `src/Service/UserService.php` | Dépendances injectées et méthodes métier existantes |
| `config/packages/security.yaml` | Configuration du hasher et protection des URL `/admin` |
| `config/routes/easyadmin.yaml` | Chargement des routes générées par EasyAdmin |

Questions : pourquoi le champ password n'apparaît-il pas dans le formulaire d'édition ? La contrainte Length appliquée à l'attribut qui contient un hash garantit-elle la longueur du mot de passe saisi ?

Le champs password n'apparaît pas a cause du faite qu'il y a ->onlyWhenCreating(). Cette formule permet restreint l'affichage du champ que sur la page de création.
La contrainte Length  ne garantie pas la longueur du mot de passe saisi car Length est appliquer a la valeur saisi se qu'il signifie avant le hash.

