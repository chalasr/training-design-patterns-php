# Étape 1 : solution du TP 1 (Singleton)

## Le kata

`AppConfig` est un Singleton classique : une propriété statique `$instance`, un constructeur et un `__clone` privés, et `instance()` qui crée l'objet au premier appel (`??=`).

Le dernier test ne passe qu'avec `resetInstance()`, appelée après chaque test. C'est le symptôme : un Singleton est un **état global**. Tout ce qu'un test y change, le test suivant en hérite.

## Pronto

- `Database` est redevenue une classe ordinaire. Personne ne va plus la chercher : on la reçoit.
- Chaque classe déclare ce dont elle a besoin dans son constructeur : `OrderRepository` reçoit `Database`, `OrderService` reçoit `OrderRepository`, `OrderIntake` reçoit `OrderService`.
- Le **conteneur de Symfony** crée chaque objet une seule fois et le passe à qui le demande. L'application a toujours **une seule base**, mais sans accès global : c'est l'instance unique sans le Singleton.
- `config/services.yaml` donne au conteneur la seule chose qu'il ne peut pas deviner : le chemin de la base (`%env(PRONTO_DATABASE)%`).
- Chaque test démarre une application neuve, donc une base neuve. `resetInstance()` n'existe plus.

## Fourni pour le TP 2

`src/Intake/OrderReader.php` et `src/Intake/ReceivedOrder.php`.
