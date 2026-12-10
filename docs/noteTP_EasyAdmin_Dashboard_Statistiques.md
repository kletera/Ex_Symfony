Questions avant de coder :
1. Un livre réservé par trois utilisateurs représente combien de livres réservés ? Combien de réservations ?
2. La somme des livres par catégorie doit-elle être égale au total des livres ? Pourquoi ?
3. Que doit afficher le taux de réservation si aucun livre n'existe ?

- Ca représente un livre réserver car un livres est associés à au moins un utilisateur. De plus on a un un total de 3 réservation.
- Non car un livre peut posséder plusieru catégorie se qu'il fait que la somme des livre par catégorie est supérieur a celui des total de livre.
- Le taux de réservation doit afficher 0 %. Il ne faut pas effectuer une division par zéro.

Question : Recherchez le rôle de getSingleScalarResult() et expliquez pourquoi le cast en int est utilisé.
- getSingleScalarResult() va nous permetre ici de retourner une valeur brute au lieu d'un objet ou d'un tableau. Le cast int est utiliser ici pour préciser que l'on veut un entier.

Questions :
Pourquoi COUNT(DISTINCT u.id) ne serait-il pas le bon calcul du nombre de réservations ?
Pourquoi un INNER JOIN exclut-il les livres sans utilisateur associé ?
- COUNT(DISTINCT u.id) ne serai pas le bon calcul car le DISTINCT va suprimer les doublon se qui va faire qu'on aura 3 réservation.
- Le INNER JOIN exclut les livres sans utilisateur associé car le but d'un INNER JOIN est de récupérer les donnéer qu'il lui sont associer.