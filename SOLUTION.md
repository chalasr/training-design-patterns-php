# Étape 7 : solution du TP 7 (Command)

- `CartCommand` est l'interface de la **commande** : `execute()` et `undo()`.
- Chaque action du panier est un objet qui sait s'exécuter et se défaire :
  - `AddPizza` retire, à l'annulation, la quantité qu'elle a ajoutée, grâce à `Cart::withdraw()`. Pas toute la ligne : les reines ajoutées avant restent ;
  - `RemovePizza` retient, au moment de s'exécuter, la quantité qu'elle retire ;
  - `ApplyCoupon` retient le code précédent, éventuellement `null`.
- `CartHistory` est l'**invocateur** : deux piles, les commandes faites et les annulées. Il ne sait pas ce qu'est une pizza : il ne connaît qu'`execute()` et `undo()`.
- Une nouvelle action vide la pile des annulées : on ne peut pas rétablir une action qui ne suit plus la dernière.

## Mémoriser l'action ou l'état ?

- **Command** : chaque action sait se défaire. C'est léger, mais chaque `undo()` est à écrire et à tester.
- **Memento**, un autre pattern : on garde une copie du panier avant chaque action, avec `clone` (le kata Prototype). C'est simple à écrire, mais coûteux pour un gros objet.

## Une commande, ça se met en file

Une commande est un objet : on peut la garder, la journaliser, l'envoyer dans une file pour plus tard. C'est le principe de Symfony Messenger. Les migrations Doctrine sont aussi des commandes avec annulation : `up()` et `down()`.
