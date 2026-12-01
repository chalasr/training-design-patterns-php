# TP 7 : Command, annuler et rétablir dans le panier

**Partir de** `etape-6` · **Solution** `etape-7` · **Durée** 40 minutes

```
git add -A && git commit -m "Mon TP 6"
git switch -c tp7 origin/etape-6
```

## Objectif

Sur le site, le client veut **annuler** sa dernière action dans le panier, comme un Ctrl+Z, puis la **rétablir**. Aujourd'hui, `Cart` modifie son contenu directement et ne garde aucune trace de ce qui s'est passé.

```
vendor/bin/phpunit --group tp7        # 7 tests rouges au départ
```

## 1. Ce qu'il faut retenir pour annuler (5 min)

Pour chaque méthode de `src/Cart.php` (`add`, `remove`, `applyCoupon`), répondez sans coder : que faut-il **mémoriser** pour pouvoir l'annuler ?

## 2. Les commandes (15 min)

Dans `src/Undo/`, namespace `Pronto\Undo` :
- **La commande** : l'interface `CartCommand`, avec `execute(): void` et `undo(): void`.
- **Les commandes concrètes**. Chacune reçoit le panier et ses paramètres dans son constructeur :
  - `new AddPizza($cart, 'reine', 2)`, quantité par défaut 1 : son annulation retire les 2 pizzas ajoutées, **pas toute la ligne** ;
  - `new RemovePizza($cart, 'reine')` : au moment de s'exécuter, elle retient la quantité qu'elle retire ;
  - `new ApplyCoupon($cart, 'ETUDIANT')` : au moment de s'exécuter, elle retient le code précédent, éventuellement `null`.

`RemovePizza` et `ApplyCoupon` modifient leurs propriétés dans `execute()` : ne les déclarez pas `readonly`.

`Cart` a besoin de deux retouches :
- une méthode `withdraw(string $pizzaName, int $quantity): void`, qui retire une quantité et supprime la ligne quand elle tombe à zéro ;
- `applyCoupon(?string $code)` accepte `null`, pour revenir à « pas de code ».

## 3. L'historique (15 min)

`CartHistory`, l'**invocateur**, garde deux piles : les commandes faites, les commandes annulées.
- `run(CartCommand $command)` exécute la commande et la range dans les faites ;
- `undo()` reprend la dernière faite, l'annule, la range dans les annulées ;
- `redo()` fait l'inverse ;
- annuler ou rétablir quand il n'y a rien à faire ne fait rien ;
- une nouvelle action efface ce qu'on pouvait rétablir.

`array_pop($this->done)` retire et renvoie le dernier élément d'un tableau, ou `null` s'il est vide.

C'est fini quand `vendor/bin/phpunit --group tp7` et `vendor/bin/phpunit` sont verts.

## Pour aller plus loin : les tickets de cuisine

Une commande est un objet : on peut la **mettre en file d'attente**, la journaliser, la rejouer plus tard.

Écrivez `PrepareOrder`, qui porte un numéro de commande, et dont `execute(OrderService $service)` met la commande au four. Mettez trois tickets dans une file (`\SplQueue`, avec `enqueue()` et `dequeue()`), puis faites-les exécuter par un « four » qui les dépile.

C'est le principe de Symfony Messenger : le message est un objet, envoyé dans une file, traité plus tard par un autre processus.

## Discuter

- Faut-il mémoriser l'action (la commande) ou l'état du panier avant l'action ? Quels sont les coûts de chaque option ?
