# TP 5 : Observer, le suivi de commande

**Partir de** `etape-4` · **Solution** `etape-5` · **Durée** 40 minutes

```
git add -A && git commit -m "Mon TP 4"
git switch -c tp5 origin/etape-4
```

## Objectif

À chaque changement d'état d'une commande, `OrderService` prévient lui-même l'écran de la cuisine, le client par SMS et le programme de fidélité. Il connaît tous ceux que la commande intéresse.

Pronto veut maintenant **prévenir les coursiers** quand une commande part en livraison. Faites en sorte que ce nouvel intéressé s'ajoute **sans modifier `OrderService`**.

```
vendor/bin/phpunit --group tp5        # 4 tests rouges au départ
```

## Ce qui vous est fourni

- `OrderStatusChanged`, l'**événement**, dans `src/Tracking/` : il porte la commande, `$event->order`.
- `CourierBoard`, le tableau des coursiers, dans `Notifications::$courierBoard`, sur le modèle de l'écran de la cuisine : `post(string $text)` et `$lines`.

## 1. Repérer les intéressés (5 min)

Dans `src/OrderService.php`, listez tout ce qui se passe **après** l'enregistrement de la commande, dans `place()` et dans `advance()`. Qui a besoin de savoir quoi, et à quel état ?

## 2. Le sujet (10 min)

Dans `src/Tracking/`, namespace `Pronto\Tracking` :
- **`Publisher`** : le sujet.
  - `subscribe(callable $subscriber): void` enregistre un abonné ;
  - `notify(OrderStatusChanged $event): void` appelle chaque abonné, **dans l'ordre d'abonnement** : `$subscriber($event);`.

Un abonné est n'importe quel `callable` : une fonction anonyme, ou un objet qui a une méthode `__invoke()`.

## 3. Les abonnés et le service (15 min)

- Dans `src/Tracking/`, quatre abonnés, chacun avec une méthode `public function __invoke(OrderStatusChanged $event): void` :
  - `KitchenDisplay`, `SmsNotifier`, `LoyaltyRewarder` : **déplacez-y** le code d'`OrderService`. Chacun décide lui-même si l'état de la commande l'intéresse. `place()` notifie aussi : à ce moment, la commande est `validée`, et le SMS de validation a son propre texte ;
  - `CourierDispatch` : quand la commande passe `en livraison`, il écrit `#12 à livrer : Alice` (numéro, nom du client) sur `Notifications::$courierBoard`.
- `OrderService` reçoit un `Publisher` dans son constructeur, et dans `place()` et `advance()`, remplace tout ce que vous avez déplacé par :
  ```php
  $this->publisher->notify(new OrderStatusChanged($order));
  ```
- **L'assemblage**, dans `config/services.yaml`, sous `services:`, au même niveau que `Pronto\Database:` :
  ```yaml
      Pronto\Tracking\Publisher:
          calls:
              - subscribe: ['@Pronto\Tracking\KitchenDisplay']
              - subscribe: ['@Pronto\Tracking\SmsNotifier']
              - subscribe: ['@Pronto\Tracking\LoyaltyRewarder']
              - subscribe: ['@Pronto\Tracking\CourierDispatch']
  ```
  `calls` demande au conteneur d'appeler `subscribe()` juste après avoir créé le `Publisher`, comme vous l'écririez à la main. C'est le seul endroit qui connaît tous les abonnés. Si les SMS, la cuisine ou la fidélité ne reçoivent plus rien (par exemple `null is identical to 'LuxSms'`), c'est cet assemblage qui manque ou qui est mal indenté.

C'est fini quand `vendor/bin/phpunit --group tp5` et `vendor/bin/phpunit` sont verts : `tests/OrderJourneyTest.php` vérifie que la cuisine, les SMS et la fidélité marchent comme avant.

## Pour aller plus loin : un abonné qui échoue

La passerelle SMS est en panne et lève une exception. Le passage au four ne doit pas échouer pour autant, et les abonnés suivants doivent être prévenus.

Le `Publisher` reçoit un logger dans son constructeur : `private readonly LoggerInterface $logger = new NullLogger()` (`use Psr\Log\LoggerInterface;` et `use Psr\Log\NullLogger;`). Dans `notify()`, attrapez l'erreur de chaque abonné (`catch (\Throwable $e)`), journalisez-la avec `$this->logger->error(...)`, et passez au suivant. Le message journalisé contient celui de l'exception.

```
vendor/bin/phpunit --group tp5-bonus
```

Lancez les groupes un par un : `--group tp5,tp5-bonus` ne lance rien.

## Discuter

- Les abonnés sont appelés l'un après l'autre. Un abonné lent ralentit `advance()`. Comment l'éviter ?
- Les abonnés dépendent-ils de l'ordre dans lequel on les prévient ? Devraient-ils ?
