# Étape 5 : solution du TP 5 (Observer) et du kata Prototype

- `OrderService` ne connaît plus ni le SMS, ni la cuisine, ni la fidélité. Après chaque changement d'état, il annonce un `OrderStatusChanged` au `Publisher`, et c'est tout.
- `Publisher` est le **sujet** : une liste d'abonnés, `subscribe()` ajoute, `notify()` appelle chacun dans l'ordre d'abonnement.
- Les **abonnés** sont dans `src/Tracking/`. Chacun a une méthode `__invoke()`, ce qui le rend appelable comme une fonction, et décide lui-même si l'état l'intéresse : `LoyaltyRewarder` ne réagit qu'à la livraison, `CourierDispatch` qu'au départ en livraison.
- L'assemblage est dans `config/services.yaml` : `calls` demande au conteneur d'appeler `subscribe()` pour chaque abonné. C'est le seul endroit qui connaît tous les abonnés. Les coursiers se sont ajoutés là, sans toucher à `OrderService`.

## Un abonné qui échoue

`notify()` attrape l'erreur de chaque abonné, la journalise et passe au suivant. Une passerelle SMS en panne n'empêche plus la commande de passer au four.

## Ce que ça coûte

- Le déroulé est moins visible : pour savoir ce qui se passe après `advance()`, il faut lire `services.yaml`.
- Les abonnés sont appelés l'un après l'autre, dans la requête. Un abonné lent ralentit tout le monde. En production, on enverrait le travail lent dans une file (Symfony Messenger).
- Symfony a son propre sujet, l'`EventDispatcher` : `#[AsEventListener]` sur une classe à la place de nos `calls`. On ne l'a pas utilisé ici pour voir le pattern sans le framework.

## Le kata Prototype

`clone` copie le panier, mais pas les objets qu'il contient : les deux paniers partageaient les mêmes `OrderLine`. Ajouter une reine augmentait la quantité de la ligne commune. La margherita et le code promo ne fuyaient pas : un tableau et une chaîne sont des valeurs en PHP, copiés avec le panier.

`Cart::__clone()` clone chaque ligne : la copie devient profonde. `Pizza` est `readonly` : immuable, elle peut être partagée sans risque.

## Ce qui reste

`Pricing::computeTotal()` choisit la remise dans un `if/elseif` sur le code promo. Le TP 6 s'en occupe.
