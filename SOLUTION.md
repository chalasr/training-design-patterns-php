# Étape 6 : solution du TP 6 (Strategy)

- `Promotion` est l'interface de la **stratégie** : une seule méthode, `discount()`.
- Chaque promotion est une petite classe, avec ses paramètres dans le constructeur : le pourcentage, l'heure, le montant par pizza. Le code de chaque branche du `if/elseif` y a été déplacé tel quel.
- `Pricing::computeTotal()` est le **contexte**. Il demande la promotion du code, appelle `discount()`, puis calcule la livraison et le total comme avant. Il ne connaît plus aucune règle de promotion.
- `MARDI` s'est ajouté avec une classe, `TuesdayDeal`, et une ligne dans le `match`.

## Le `match` de `promotion()`, n'est-ce pas un `if` déguisé ?

Il reste un choix par code, mais il ne contient plus que des noms et des paramètres. Le calcul est dans chaque classe, testable seul : `(new HappyHour(10, 18))->discount($order)`. On pourrait aller plus loin : charger les promotions depuis une base, pour que le marketing en crée sans développeur. Le `match` deviendrait une table.

## Classe ou fonction ?

Une promotion sans état et à une seule méthode pourrait être une fonction anonyme. La classe se justifie par ses paramètres, par le type `Promotion` qui documente le contrat, et par la place qu'elle laisse à une deuxième méthode, comme un libellé à afficher sur la facture.

## Ce qui reste

Le panier se modifie directement et ne garde aucune trace. Le TP 7 ajoute l'annulation.
