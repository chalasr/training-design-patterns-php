# Pronto : projet de travaux pratiques, formation Design Patterns

Pronto est une pizzeria qui livre à domicile, en France et en Belgique. Ce dépôt est le code des travaux pratiques des jours 1 et 2.

C'est une petite application Symfony. Le code des TP est du PHP objet ordinaire : vous n'avez pas besoin de connaître Symfony.

Il part d'un code qui marche mais qui résiste au changement (branche `etape-0`). TP après TP, on y introduit un pattern **là où le code en a besoin**.

- Les règles métier : [docs/regles-metier.md](docs/regles-metier.md)
- Les énoncés des TP : [docs/tp/](docs/tp/)
- Vous venez de Python ? [docs/php-depuis-python.md](docs/php-depuis-python.md)

## Installation (une seule fois)

Deux possibilités. Choisissez **une** des deux.

**A. Avec PHP installé sur votre machine** (PHP 8.4 ou plus récent, avec l'extension `pdo_sqlite`, et Composer) :

```
git clone https://github.com/chalasr/training-design-patterns-php.git pronto
cd pronto
composer install
vendor/bin/phpunit
```

**B. Avec Docker**, sans rien installer d'autre :

```
git clone https://github.com/chalasr/training-design-patterns-php.git pronto
cd pronto
docker compose up -d
docker compose exec php composer install
docker compose exec php vendor/bin/phpunit
```

Avec Docker, préfixez par `docker compose exec php` les commandes `composer` et `vendor/bin/phpunit`. Les commandes `git` se lancent normalement.

Résultat attendu sur `etape-0` : `OK (19 tests, 29 assertions)`. Le nombre de tests augmente d'une étape à l'autre.

## Vérifier son travail

```
vendor/bin/phpunit                    # le filet de sécurité : doit rester vert
vendor/bin/phpunit --testdox          # les mêmes tests, lus comme des phrases
vendor/bin/phpunit --group tp1        # les tests du TP 1 : rouges au départ
vendor/bin/phpunit --testsuite katas  # les tests des katas
```

## Déroulé des TP

Chaque étape corrigée a sa branche. **Chaque TP démarre de la branche de l'étape précédente**, dans une branche à vous. Avant de changer de branche, enregistrez votre travail, sinon Git refuse :

```
git add -A && git commit -m "Mon TP"
git switch -c tp2 origin/etape-1
```

| TP | Pattern | Partir de | Solution |
|---|---|---|---|
| [TP 1](docs/tp/tp1-singleton.md) | Singleton | `etape-0` | `etape-1` |
| [TP 2](docs/tp/tp2-factory-method.md) | Factory Method | `etape-1` | `etape-2` |
| [TP 3](docs/tp/tp3-abstract-factory.md) | Abstract Factory | `etape-2` | `etape-3` |
| [TP 4](docs/tp/tp4-builder.md) | Builder | `etape-3` | `etape-4` |
| [Kata](docs/tp/kata-prototype.md) | Prototype | votre branche du TP 4 | `etape-5` |
| [TP 5](docs/tp/tp5-observer.md) | Observer | `etape-4` | `etape-5` |
| [TP 6](docs/tp/tp6-strategy.md) | Strategy | `etape-5` | `etape-6` |
| [TP 7](docs/tp/tp7-command.md) | Command | `etape-6` | `etape-7` |

Le matin du jour 2, récupérez les nouvelles branches avant de changer de branche : `git fetch`.

En retard ou bloqué ? Repartez de la solution : `git switch -c tp2 origin/etape-1`. Chaque branche contient un `SOLUTION.md` qui explique ses choix. Pour voir ce qu'une étape a changé : `git diff origin/etape-1 origin/etape-2`.

Le test `tests/OrderJourneyTest.php` passe **à toutes les étapes, sans modification** : c'est le filet de sécurité de chaque refactoring.

## L'IA pendant les TP

Vous n'en avez pas besoin. Si vous en utilisez une, écrivez d'abord votre version : elle sert de relecteur (voir [AGENTS.md](AGENTS.md)).
