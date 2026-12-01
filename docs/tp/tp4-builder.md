# TP 4 : Builder, la pizza sur mesure

**Partir de** `etape-3` · **Solution** `etape-4` · **Durée** 35 minutes

```
git add -A && git commit -m "Mon TP 3"
git fetch
git switch -c tp4 origin/etape-3
```

## Objectif

Sur le site, le client compose sa pizza : taille, pâte, base, garnitures, et même une pizza moitié-moitié. Elle est créée par `Menu::customPizza()`, une méthode à six paramètres dont trois listes. On se trompe facilement d'ordre, et elle laisse passer deux pizzas que les règles interdisent.

Remplacez-la par un **Builder** : la pizza se construit étape par étape, et **toutes** les règles sont vérifiées au moment de `build()`.

```
vendor/bin/phpunit --group tp4        # 9 tests sur 10 rouges au départ
```

## 1. Trouver les deux règles oubliées (5 min)

Comparez `Menu::customPizza()` (dans `src/Menu/Menu.php`) avec la section « La pizza sur mesure » de `docs/regles-metier.md`. Deux règles ne sont pas vérifiées : lesquelles ?

## 2. Le builder (15 min)

Créez `src/Menu/PizzaBuilder.php` et `src/Menu/InvalidPizza.php`, dans le namespace `Pronto\Menu`.

```php
$pizza = (new PizzaBuilder())->size('L')->dough('fine')->left('jambon')->right('chevre', 'miel')->build();
```

- `InvalidPizza` hérite de `\InvalidArgumentException`.
- Le builder **mémorise** les choix dans des propriétés privées. Valeurs par défaut : pâte `classique`, base `tomate`, aucune garniture, **pas de taille** (`?string $size = null`).
- Chaque étape renvoie le builder lui-même, ce qui permet d'enchaîner : elle se termine par `return $this;`, avec le type de retour `self`.
  - `size(string $size)`, `dough(string $dough)`, `base(string $base)` ;
  - `topping(string ...$toppings)`, `left(string ...$toppings)`, `right(string ...$toppings)` acceptent plusieurs garnitures : `...` les reçoit dans un tableau. Elles **ajoutent** aux garnitures déjà choisies : `array_push($this->toppings, ...$toppings);`.
- Une propriété et une méthode peuvent porter le même nom : `$this->size` et `size()` cohabitent sans problème.
- `build(): Pizza` vérifie **toutes** les règles et lève `InvalidPizza` au premier problème. Les tailles, pâtes et prix sont dans les constantes de `Menu` ; ajoutez-y `BASES`. La pizza s'appelle `sur-mesure`.

## 3. Brancher (10 min)

- `WebReader` construit la pizza sur mesure avec le builder. Pour passer un tableau à `topping()` : `->topping(...($custom['toppings'] ?? []))`, de même pour `left()` et `right()`.
- Supprimez `Menu::customPizza()` et `tests/MenuTest.php` : `tests/PizzaBuilderTest.php` le remplace.

C'est fini quand `vendor/bin/phpunit --group tp4` et `vendor/bin/phpunit` sont verts.

## Pour aller plus loin : un builder pour les tests

Relisez `tests/PricingTest.php` : chaque test construit sa commande avec `orderOf()` et ses paramètres optionnels. Écrivez `tests/OrderBuilder.php` (namespace `Pronto\Tests`) :

```php
$order = OrderBuilder::anOrder()->withPizza('reine', 2)->withPromoCode('ETUDIANT')->forAStudent()->build();
```

- `anOrder()` est statique et renvoie un builder neuf ;
- `withPizza(string $name, int $quantity = 1)`, `withPromoCode(string $code)`, `forAStudent()`, `placedAt(string $when)` ;
- par défaut : la cliente Alice (`+33612345678`, France), canal `web`, commande passée le `2026-12-03 12:00`.

Puis réécrivez `tests/PricingTest.php` avec. Pour le happy hour, fixez l'heure : `->placedAt('2026-12-03 18:00')`. Le test ne dit plus que ce qu'il vérifie. Le corrigé en a besoin : le TP 6 s'en sert.

## Discuter

- PHP a les arguments nommés : `new Pizza(size: 'L', dough: 'fine')`. Qu'est-ce qui justifie quand même un builder ici ?
- Une méthode qui renvoie `$this`, est-ce toujours un builder ?
