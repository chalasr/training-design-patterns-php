# Étape 4 : solution du TP 4 (Builder)

## Le builder de pizza

- `PizzaBuilder` mémorise les choix, étape par étape. Chaque étape renvoie `$this`, ce qui permet d'enchaîner.
- `build()` est le seul endroit qui vérifie les règles. Les deux règles oubliées par `Menu::customPizza()` y sont : la base, et une garniture sur chaque moitié.
- Les deux dernières règles portent sur plusieurs choix à la fois : la taille et les moitiés. C'est pour elles que la vérification attend la fin. Si on vérifiait dans `left()`, on ne connaîtrait peut-être pas encore la taille.
- `WebReader` construit la pizza avec le builder. `Menu::customPizza()` et `tests/MenuTest.php` ont disparu.

## Le builder de test

`tests/OrderBuilder.php` fournit une commande valide par défaut. Chaque test de `PricingTest` ne précise que ce qu'il vérifie : deux reines, le code `ETUDIANT`, un client étudiant. `orderOf()` et ses paramètres optionnels ont disparu.

## Builder ou arguments nommés ?

PHP a les arguments nommés : `new Pizza('sur-mesure', 1300, size: 'L')`. Quand un objet se crée en une fois et sans règle d'ensemble, ils suffisent. Le builder se justifie ici par la construction en plusieurs étapes, et surtout par les règles qui portent sur l'ensemble.

## Ce qui reste

`OrderService` appelle encore lui-même la passerelle SMS, l'écran de la cuisine et la fidélité. Le TP 5 s'en occupe.
