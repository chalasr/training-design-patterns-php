# TP 6 : Strategy, les promotions

**Partir de** `etape-5` · **Solution** `etape-6` · **Durée** 30 minutes

```
git add -A && git commit -m "Mon TP 5"
git switch -c tp6 origin/etape-5
```

## Objectif

`Pricing::computeTotal()` calcule le prix de toutes les commandes, quel que soit le canal. La remise y est choisie dans un `if/elseif` sur le code promo. Chaque nouvelle promotion oblige à modifier ce calcul central.

Le marketing lance le code `MARDI` : 2 € de remise par pizza, le mardi uniquement. Ajoutez-le **sans toucher au calcul de la livraison ni du total**.

```
vendor/bin/phpunit --group tp6        # 4 tests rouges au départ
```

## 1. Repérer ce qui varie (5 min)

Dans `src/Pricing/Pricing.php`, qu'est-ce qui change d'une promotion à l'autre ? Qu'est-ce qui reste identique ?

## 2. Une classe par promotion (15 min)

Dans `src/Pricing/`, namespace `Pronto\Pricing` :
- **La stratégie** : l'interface `Promotion`, avec une seule méthode, `discount(Order $order): int`, la remise en centimes. Une promotion refusée lève `PromotionRefused`.
- **Les stratégies concrètes**. Déplacez le code de chaque branche dans sa classe. Les paramètres arrivent par le constructeur :
  - `new StudentDiscount(20)` : le pourcentage ;
  - `new HappyHour(10, 18)` : le pourcentage et l'heure. `format('G')` rend l'heure en chaîne (`'18'`) : convertissez-la avec `(int)` avant de la comparer à `$this->hour` ;
  - `new ThreeForTwo()`.
- **Le contexte** : `computeTotal()` demande la promotion du code à une méthode privée, puis appelle `discount()`. Un `match` fait ce travail :
  ```php
  private static function promotion(string $code): Promotion
  {
      return match ($code) {
          'ETUDIANT' => new StudentDiscount(20),
          // ...
          default => throw new PromotionRefused("Code inconnu : $code"),
      };
  }
  ```

  Sans code promo (`null`), la remise vaut 0 : n'appelez pas `promotion()`.

Point d'étape : `vendor/bin/phpunit` vert. Le premier test du groupe `tp6` reste rouge jusqu'à `TuesdayDeal`.

## 3. La nouvelle promotion (10 min)

`new TuesdayDeal(200)`, sous le code `MARDI` : 2 € par pizza le mardi, rien les autres jours. La remise ne dépasse jamais le prix des pizzas.

- Le jour de la semaine : `$order->placedAt->format('N')` rend `'1'` pour lundi, `'2'` pour mardi.
- Le nombre de pizzas : `$order->pizzaCount()`.

C'est fini quand `vendor/bin/phpunit --group tp6` et `vendor/bin/phpunit` sont verts.

## Pour aller plus loin : des fonctions plutôt que des classes

Une stratégie sans état et à une seule méthode ressemble beaucoup à une fonction. Dans un fichier de brouillon, esquissez une version où chaque promotion est une fonction anonyme :

```php
$threeForTwo = function (Order $order): int { /* ... */ };
$studentDiscount = fn (int $percent) => function (Order $order) use ($percent): int { /* ... */ };
```

Qu'est-ce qui se lit le mieux ? Que perd-on (le type `Promotion`, un nom à afficher sur la facture, plusieurs méthodes) ?
