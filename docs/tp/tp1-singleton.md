# TP 1 : Singleton, l'écrire puis s'en passer

**Partir de** `etape-0` · **Solution** `etape-1` · **Durée** 45 minutes

```
git switch -c tp1 origin/etape-0
```

## Objectif

Écrire un Singleton, voir le problème qu'il pose quand il sert d'accès global, puis le remplacer par une instance unique **injectée**.

## 1. Kata : écrire un Singleton (10 min)

Dans `katas/Singleton/AppConfig.php`, faites de `AppConfig` un Singleton :
- `AppConfig::instance()` renvoie toujours le même objet ;
- `new AppConfig()` et `clone` sont interdits (constructeur et `__clone` privés).

```
vendor/bin/phpunit --testsuite katas
```

Trois tests passent au vert. **Le quatrième reste rouge** : `testTheNextTestStartsFromTheDefaultSettings`. Ne cherchez pas longtemps à le corriger. Demandez-vous seulement : pourquoi échoue-t-il, et que faudrait-il ajouter à la classe pour qu'il passe ?

## 2. Diagnostic (5 min)

1. Ouvrez `tests/PizzeriaTestCase.php`. Mettez en commentaire la ligne `Database::resetInstance();`.
2. Lancez `vendor/bin/phpunit` : deux tests échouent.
3. Lancez un de ces tests seul : `vendor/bin/phpunit --filter testAPhoneOrderIsNumberedAndInvoiced`. Il passe.
4. Remettez la ligne.

Question : pourquoi un test passe-t-il seul et échoue-t-il avec les autres ?

## 3. Refactoring : une seule base, sans accès global (25 min)

Les tests à faire passer :

```
vendor/bin/phpunit --group tp1        # 3 tests rouges au départ
```

1. **`Database`** : supprimez `instance()`, `resetInstance()` et la propriété statique. Il reste une classe ordinaire.
2. **Chaque classe reçoit ce dont elle a besoin dans son constructeur**, au lieu d'aller le chercher :
   - `OrderRepository` reçoit `private readonly Database $database` et utilise `$this->database` ;
   - `OrderService` reçoit `private readonly OrderRepository $orders` ;
   - `OrderIntake` reçoit `private readonly OrderService $service`.
3. **Symfony assemble les objets.** Il lit les constructeurs, crée chaque objet une seule fois et le passe à qui le demande. Il lui manque une information : le chemin de la base. Dans `config/services.yaml`, ajoutez les trois lignes marquées, **juste avant `when@test:`**, avec la même indentation que `Pronto\:` :
   ```yaml
   services:
       _defaults:
           autowire: true
           autoconfigure: true

       Pronto\:
           resource: '../src/'
           exclude:
               - '../src/Kernel.php'

       Pronto\Database:                              # ajouté
           arguments:                                 # ajouté
               $path: '%env(PRONTO_DATABASE)%'        # ajouté

   when@test:
       ...
   ```
4. **Le contrôleur** demande ses objets au lieu de faire `new` : ajoutez-les en paramètres de chaque action, par exemple `public function receive(string $channel, Request $request, OrderIntake $intake)`.
5. **Les tests** : dans `tests/PizzeriaTestCase.php`, retirez `Database::resetInstance()`. Dans `receiveOrder()`, `advance()` et `orders()`, remplacez chaque `new` par une demande au conteneur, par exemple :
   ```php
   return self::getContainer()->get(OrderIntake::class)->receive($channel, $payload, $now);
   ```
   Chaque test démarre une application neuve (`bootKernel()`), donc une base neuve.

Lancez les tests **une fois les cinq points faits**. Avant, Symfony peut afficher « service has been removed or inlined » : ce n'est pas une erreur de votre part, le conteneur n'a simplement encore personne qui demande ces objets.

C'est fini quand `vendor/bin/phpunit --group tp1` et `vendor/bin/phpunit` sont verts. `tests/OrderJourneyTest.php` ne change pas.

## Pour aller plus loin

- `Notifications` contient encore trois objets statiques : `$outbox`, `$kitchenScreen`, `$loyalty`. Sont-ils un problème ? On les retrouvera au jour 2.
- Avec Symfony, comment obtenir **deux** instances différentes d'un service, si on en avait besoin ? Cherchez `shared: false` dans la documentation.
