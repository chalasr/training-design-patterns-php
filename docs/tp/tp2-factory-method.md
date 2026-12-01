# TP 2 : Factory Method, les canaux de commande

**Partir de** `etape-1` · **Solution** `etape-2` · **Durée** 40 minutes

```
git add -A && git commit -m "Mon TP 1"
git switch -c tp2 origin/etape-1
```

## Objectif

`OrderIntake::receive()` lit trois formats de commande dans un seul `if/elseif`, puis applique un traitement commun : vérifier la commande, l'enregistrer. Pronto ouvre un quatrième canal, la **borne de commande** en boutique. Ajoutez-le sans toucher au traitement commun.

```
vendor/bin/phpunit --group tp2        # 2 tests sur 4 rouges au départ
```

## Ce qui vous est fourni

Dans `src/Intake/` :
- `OrderReader`, l'interface du **produit** : `read(mixed $payload): ReceivedOrder` ;
- `ReceivedOrder`, ce qu'un lecteur a lu : `customer`, `lines`, `promoCode`.

## 1. Les produits : un lecteur par canal (10 min)

Créez `WebReader`, `PhoneReader` et `PartnerReader` dans `src/Intake/`. Chacun implémente `OrderReader`.

Déplacez-y **tel quel** le code de chaque branche du `if/elseif`, et terminez par `return new ReceivedOrder($customer, $lines, $promoCode);`.

Chaque fichier commence par `<?php` et `namespace Pronto\Intake;`. Ajoutez les `use` des classes utilisées (`use Pronto\Menu\Menu;`, `use Pronto\Order\Customer;`, `use Pronto\Order\OrderLine;`…). La constante `PARTNER_SKUS` part dans `PartnerReader`.

## 2. Le créateur et ses sous-classes (15 min)

- **`OrderIntake` devient abstraite** : remplacez `final class` par `abstract class`. Elle garde le traitement commun dans `receive(mixed $payload, \DateTimeImmutable $now): Order`. Le paramètre `$channel` disparaît : dans `new Order(...)`, il devient `$this->channel()`.
- Elle déclare deux méthodes abstraites :
  - `abstract public function channel(): string;`
  - `abstract protected function createReader(): OrderReader;` : la **méthode de fabrication**.
- `receive()` commence par `$received = $this->createReader()->read($payload);`, puis continue avec `$received->customer`, `$received->lines` et `$received->promoCode`.
- Les **créateurs concrets** `WebIntake`, `PhoneIntake` et `PartnerIntake`, dans `src/Intake/`, héritent d'`OrderIntake` et redéfinissent `channel()` et `createReader()`. Rien d'autre.

## 3. Choisir le canal, et ajouter la borne (10 min)

- **`OrderReception`** (dans `src/`) choisit l'intake du canal. Elle reçoit les intakes dans son constructeur, un paramètre par intake (`WebIntake $web, PhoneIntake $phone, ...`), et sa méthode `receive(string $channel, mixed $payload, \DateTimeImmutable $now): Order` appelle le bon. Pour un canal inconnu, elle lève `InvalidOrder`.
- Le contrôleur et `tests/PizzeriaTestCase.php` (méthode `receiveOrder()`) passent par `OrderReception`.
- **La borne** : `KioskReader` et `KioskIntake`, canal `kiosk`. Son format :
  ```php
  ['phone' => '+33612345678', 'pizzas' => ['reine', 'reine', 'margherita']]
  ```
  Le client s'appelle « Client borne », il est en France, la borne n'accepte pas de code promo. Les pizzas identiques sont regroupées sur une seule ligne (`array_count_values()` fait ce travail).

C'est fini quand `vendor/bin/phpunit --group tp2` et `vendor/bin/phpunit` sont verts.

## Pour aller plus loin

- Ajouter un canal oblige encore à modifier le constructeur d'`OrderReception`. Symfony sait injecter « tous les services qui implémentent une interface » : cherchez `AutowireIterator` dans la documentation. Qu'est-ce qu'on y gagne, qu'est-ce qu'on y perd en lisibilité ?
- Une sous-classe par canal, est-ce indispensable ? Esquissez une variante où `OrderIntake` n'est plus abstraite et reçoit son lecteur dans le constructeur. Laquelle préférez-vous ?
