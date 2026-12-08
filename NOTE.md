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

Question : quelle est la différence entre linkToCrudAction() et linkToRoute() ?
La différence entre les deux est que linkToCrudAction() va s'executer en fonction de la métode du controleur CRUD tandit que linkToRoute() vas s'exécuter en fonction de la route d'un controleur simple Symfony.


Questions : qui génère la route ? Quel est le rôle de MapEntity ? Pourquoi le GET ne doit-il modifier aucune donnée ?
- C'est EasyCorp qui gère la route grace a AdminRoute
- Le rôle de MapEntity est en foction de l'Entiter qui lui est donnée il vas chercher automatiquement la donnée voulue ici id.
- Le GET doit modifier aucune donnée car sont but est de lire et non de écrire ou modifier des donnée. 

Questions : pourquoi utiliser le layout du bundle plutôt que base.html.twig ? Quel est l'intérêt de conserver le contexte EasyAdmin ?
- Car c'est plus sécuriser et c'est plus pratique d'utiliser le bundel existant que celui de base.
- 

Questions : pourquoi ne pas utiliser md5() ou sha256() ? Pourquoi persist() n'est-il pas nécessaire pour une entité existante déjà managée ? Quel serait l'intérêt de réutiliser ce service depuis une commande Symfony ?
- On n'utilise pas md5() ou sha256() ici car se sont des fonction inadapter au stockage de mot de passe.
- persist n'est pas présent ici car notre classe User possède des doctine se qu'il nous permet de voir automatiquement toute les modification. 
- Réutiliser ce service va nous permetre de centraliser la logique métier et d'éviter de dupliquer le code.


Question : quel problème le pattern Post/Redirect/Get permet-il d'éviter lorsque l'utilisateur actualise la page après une modification réussie ?
