# Étape 3 : solution du TP 3 (Abstract Factory)

- `src/Country/` regroupe la famille de chaque pays :
  - les trois produits : `PhoneValidator`, `SmsGateway`, `InvoiceFormatter` ;
  - la fabrique abstraite `CountryKit` ;
  - les fabriques concrètes `FranceKit`, `BelgiumKit`, `LuxembourgKit`.
- Les trois `if` sur le pays ont disparu. Chaque endroit demande la fabrique du pays à `CountryKits::for()`, puis le produit dont il a besoin. Un client belge ne peut plus recevoir un SMS français avec une facture belge : tout vient de la même fabrique.
- Le Luxembourg s'ajoute avec deux classes (`LuxembourgKit`, `LuxSmsGateway`) et une ligne dans `CountryKits`. `OrderIntake`, `OrderService` et `Invoice` n'ont pas changé.

## `CountryKits::for()` est statique : est-ce un Singleton déguisé ?

Non. `Database::instance()` gardait un **état** partagé : une connexion, des données. `CountryKits::for()` ne garde rien : il crée une fabrique neuve à chaque appel. Un appel statique sans état ne fuit pas d'un test à l'autre. Il reste moins souple qu'une dépendance injectée : on ne peut pas le remplacer dans un test.

## Fallait-il une fabrique ?

- Le validateur et la facture sont surtout de la **donnée** : un motif, un nom de société, un taux.
- La fabrique se justifie par les passerelles SMS : en production, chacune parle à une API différente. C'est du **comportement**.
- Elle se justifie surtout par la règle : la famille vient d'un seul endroit.

## Ce qui reste

`OrderService` appelle encore en dur la passerelle SMS, l'écran de la cuisine et la fidélité. Le jour 2 s'en occupe.
