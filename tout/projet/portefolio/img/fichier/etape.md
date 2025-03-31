# Intelligator
## Back 🟠
### Synchronisation 🟢
L'objectif est de pouvoir récuperer n'importe que donnée décrit sous forme de `SourceEntity`, venant d'une `Source` et correspondant a une `Entity`
### Extraction 🟢
L'objectif est de découper le contenu de chaque `Entity` pour créer des `Extract`
#### Embedding 🟢
L'`extract` de chaque `Extract` doit etre tranformer en vecteur a travers une `IaService`
### Requetes 🟢
L'objectif est de pouvoir écrire une requete en [language naturel](https://fr.wikipedia.org/wiki/Langage_naturel "Page wikipédia du language naturel") et de récuperer une réponse en language naturel. Pour cela il faut calculer le vecteur de la requete, récuperer tout les `Extract` et faire un calcule de cosimilarité entre le vecteur de notre requete et ceux de nos `Extract` pour obtenir les `idEntity` concernés par la requete. On récupere le contenu des `Entity` de cet `id` sous forme de `Reference` qu'on met dans une requete qu'on formule a l'`IaService` qui nous formule une `Response`.
#### Filtrage 🔴
L'objectif est de pouvoir selectionner de filtrer la demande pour réduire le nombre d'`Extract` sur les quels on fait la recherche.
#### Cluster 🔴
L'objectif est d'optimiser le calcule de cosimilarité en fesant des groupes de vecteurs représentés par un vecteur moyen. On cherche le.s cluster.s le plus proche de la requete et on cherche dans ce.s cluster.s quels `Extract` est le plus proche.
## Front 🔴
