# Étape 2 : solution du TP 2 (Factory Method)

- **Le produit** : `OrderReader`. Un lecteur par format : `WebReader`, `PhoneReader`, `PartnerReader`, `KioskReader`. Chacun contient tel quel le code d'une branche de l'ancien `if/elseif`.
- **Le créateur** : `OrderIntake`, devenue abstraite. `receive()` garde le traitement commun (vérifier, enregistrer) et obtient son lecteur par la **méthode de fabrication** `createReader()`.
- **Les créateurs concrets** : `WebIntake`, `PhoneIntake`, `PartnerIntake`, `KioskIntake`. Ils ne font que deux choses : dire leur canal, fabriquer leur lecteur.
- La borne s'est ajoutée **sans toucher au traitement commun** : deux classes, et une ligne dans `OrderReception`.
- `OrderReception` choisit l'intake du canal. Ce choix vit dans une classe à part, pas dans le contrôleur : le contrôleur HTTP et les tests passent par le même point d'entrée.

## Fallait-il des sous-classes ?

Pas forcément. `OrderIntake` pourrait recevoir son lecteur dans le constructeur : on aurait une seule classe et quatre configurations. C'est souvent plus simple. La sous-classe se justifie quand chaque variante redéfinit **plusieurs** choses, ou quand le framework impose l'héritage.

## Fourni pour le TP 3

Les interfaces de `src/Country/` et l'exception `UnservedCountry`.
