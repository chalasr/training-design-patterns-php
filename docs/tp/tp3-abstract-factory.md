# TP 3 : Abstract Factory, Pronto au Luxembourg

**Partir de** `etape-2` · **Solution** `etape-3` · **Durée** 40 minutes

```
git add -A && git commit -m "Mon TP 2"
git switch -c tp3 origin/etape-2
```

## Objectif

Le pays du client décide de trois choses : la validation du téléphone, la passerelle SMS et la facture. Aujourd'hui, un `if` sur le pays est écrit à trois endroits. Pronto ouvre au Luxembourg.

La règle à garantir : **on ne mélange jamais deux pays**. Un client belge a une validation belge, un SMS belge et une facture belge.

```
vendor/bin/phpunit --group tp3        # rouges au départ
```

## Ce qui vous est fourni

Dans `src/Country/`, les interfaces :
- les trois **produits** : `PhoneValidator` (`isValid(string $phone): bool`), `SmsGateway` (`send(string $phone, string $message): void`), `InvoiceFormatter` (`header(): string`, `vatRate(): int`) ;
- la **fabrique abstraite** `CountryKit` : `createPhoneValidator()`, `createSmsGateway()`, `createInvoiceFormatter()` ;
- `UnservedCountry`, l'exception d'un pays non desservi.

## 1. Repérer la famille (5 min)

Cherchez `country` dans `src/`. Pour chaque endroit, notez ce qui dépend du pays.

## 2. Les produits et les fabriques (15 min)

Dans `src/Country/` :
- **Les produits concrets.**
  - `RegexPhoneValidator` : reçoit son expression régulière dans son constructeur. Un seul validateur sert donc à tous les pays.
  - `SmsFranceGateway` et `BelSmsGateway` : ajoutent un `SentSms` dans `Notifications::$outbox`, avec le nom du fournisseur (`SmsFrance`, `BelSms`). Ce sont des simulations.
  - `CompanyInvoice` : reçoit l'en-tête et le taux de TVA dans son constructeur.
- **Les fabriques concrètes.** `FranceKit` et `BelgiumKit` implémentent `CountryKit`. Les valeurs sont dans `docs/regles-metier.md` et dans le code actuel.
- **Le choix du pays.** `CountryKits` (au pluriel) : `CountryKits::for(string $country): CountryKit` rend la fabrique du pays, ou lève `UnservedCountry`.

## 3. Brancher, puis ouvrir le Luxembourg (15 min)

- Remplacez les trois `if` :
  - `OrderIntake::receive()` valide le téléphone avec `createPhoneValidator()`. Elle convertit `UnservedCountry` en `InvalidOrder` ;
  - `OrderService` envoie ses SMS avec `createSmsGateway()` ;
  - `Invoice::render()` prend l'en-tête et la TVA dans `createInvoiceFormatter()`.
- Supprimez `Notifications::sendSms()`.
- **Le Luxembourg**, sans modifier `OrderIntake`, `OrderService` ni `Invoice` : seul `CountryKits::for()` gagne une ligne. Créez `LuxembourgKit`, code pays `LU` :
  - téléphone : `+352` suivi de 6 à 9 chiffres ;
  - passerelle SMS : `LuxSmsGateway`, fournisseur `LuxSms` ;
  - facture : « Pronto Luxembourg SARL - 2 place de la Burrata, 1111 Luxembourg », TVA 3 %.

C'est fini quand `vendor/bin/phpunit --group tp3` et `vendor/bin/phpunit` sont verts.

## Pour aller plus loin

- `CountryKits::for()` est statique. Est-ce le même problème que `Database::instance()` au TP 1 ? Qu'est-ce qui change ?
- Une bonne partie de la famille est de la **donnée** : un préfixe, un nom, un taux. Qu'est-ce qui justifie quand même une fabrique ?
