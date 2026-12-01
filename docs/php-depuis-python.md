# PHP quand on vient de Python

Une page pour lire et écrire le code des TP. Rien de plus.

| Python | PHP |
|---|---|
| `self.name` | `$this->name` (les variables commencent par `$`) |
| `order.customer.name` | `$order->customer->name` |
| `Menu.pizza("reine")` (méthode de classe) | `Menu::pizza('reine')` (méthode statique : `::`) |
| `"Commande " + str(n)` ou f-string | `"Commande $n"` ou `'Commande '.$n` (le `.` concatène) |
| `None` | `null` |
| `list`, `dict` | un seul type : `array`. `[1, 2]` ou `['FR' => 10, 'BE' => 6]` |
| `len(items)` | `count($items)` |
| `for x in items:` | `foreach ($items as $x) {` |
| `for key, value in d.items():` | `foreach ($d as $key => $value) {` |
| `raise InvalidOrder("...")` | `throw new InvalidOrder('...');` |
| `try / except X as e` | `try { } catch (X $e) { }` |
| `isinstance(x, Pizza)` | `$x instanceof Pizza` |
| `x == y` | `$x === $y` (comparaison stricte : utilisez toujours `===`) |
| `items.append(x)` | `$items[] = $x;` |
| `Optional[str]`, `str \| None` | `?string` |
| `x if x is not None else y` | `$x ?? $y` |
| `if self.x is None: self.x = y` | `$this->x ??= $y;` |
| `f"n° {order.number}"` | `"n° {$order->number}"` (accolades pour une propriété) |
| `Menu.SIZES` (constante de classe) | `self::SIZES` dans la classe, `Menu::SIZES` ailleurs |
| `Pizza` (la classe elle-même) | `Pizza::class` (son nom complet, en chaîne) |
| `match` (3.10+) | `match ($x) { 'a' => 1, default => 2 }` (une expression qui rend une valeur) |

## Fichiers, namespaces et imports

Une classe par fichier, et le fichier porte le nom de la classe. Le **namespace** suit le dossier sous `src/` :

```php
<?php                                   // première ligne de chaque fichier

namespace Pronto\Intake;                // le fichier est dans src/Intake/

use Pronto\Menu\Menu;                   // comme : from pronto.menu import Menu
use Pronto\Order\Customer;

final class WebReader implements OrderReader
{
    // ...
}
```

Une classe du **même** namespace s'utilise sans `use`. Pour toutes les autres, un `use` en haut du fichier. L'oubli le plus fréquent se voit ainsi : `Class "Pronto\Intake\Menu" not found`. PHP a cherché `Menu` dans le namespace courant : il manque `use Pronto\Menu\Menu;`.

## Les classes

```php
final class OrderService                      // final : personne ne peut en hériter
{
    public function __construct(               // le constructeur, comme __init__
        private OrderRepository $orders,       // déclare ET remplit $this->orders
    ) {
    }

    public function place(Order $order): Order // types des paramètres et du retour
    {
        $this->orders->add($order);

        return $order;
    }
}
```

- `public`, `protected`, `private` : visible partout, dans la classe et ses enfants, dans la classe seulement.
- `readonly` : la propriété ne change plus après le constructeur.
- `static` : appartient à la classe, pas à un objet. On l'appelle avec `::`.
- `self` : la classe courante. `new self()` crée un objet de cette classe.

## Interfaces et classes abstraites

```php
interface OrderReader                          // un contrat : comme une classe ABC sans code
{
    public function read(mixed $payload): ReceivedOrder;
}

final class WebReader implements OrderReader   // implements : remplit le contrat
{
    public function read(mixed $payload): ReceivedOrder { /* ... */ }
}

abstract class OrderIntake                     // comme une classe ABC
{
    abstract protected function createReader(): OrderReader;  // comme @abstractmethod
}

final class WebIntake extends OrderIntake      // extends : hérite
{
    protected function createReader(): OrderReader
    {
        return new WebReader();
    }
}
```

Différence majeure avec Python : **une classe doit déclarer `implements`**. Le duck typing ne suffit pas quand un paramètre est typé par une interface.

## Pour le jour 2

| Python | PHP |
|---|---|
| `def topping(self, *toppings)` | `public function topping(string ...$toppings): self` (`$toppings` est un tableau) |
| `builder.topping(*items)` | `$builder->topping(...$items)` |
| `return self` (pour enchaîner) | `return $this;` |
| `copy.copy(cart)` | `clone $cart` (copie superficielle : les objets contenus sont partagés) |
| `__deepcopy__` | `__clone()`, appelée sur la copie juste après `clone` |
| `__call__` | `__invoke()` : l'objet s'appelle comme une fonction, `$notifier($event)` |
| `lambda event: ...` | `fn ($event) => ...` (une seule expression), ou `function ($event) { ... }` |
| une fonction qui lit une variable extérieure | `function ($event) use ($received) { ... }` ; pour la modifier : `use (&$received)` |
| `Callable[[Event], None]` | `callable` |
| `class OrderStatus(str, Enum)` | `enum OrderStatus: string` ; `OrderStatus::Placed->value` vaut `'validée'` |
| `[*a, *b]` | `[...$a, ...$b]`, ou `array_push($a, ...$b)` pour ajouter à `$a` |

Trois pièges :
- `foreach ($lines as $line) { $line = ...; }` ne change pas le tableau : `$line` est une copie de la variable. Écrivez `$lines[$i] = ...`, ou utilisez `array_map()`.
- Une propriété et une méthode peuvent porter le même nom : `$this->size` et `size()` ne se gênent pas.
- Une propriété `readonly` ne peut être écrite qu'une fois, dans le constructeur. Un objet qui doit retenir quelque chose plus tard ne la déclare pas `readonly`.

Différence importante avec Python : **un tableau PHP est une valeur**. L'affecter ou le copier le duplique, comme une chaîne. Les **objets**, eux, sont partagés, comme en Python.

## Ce que fait Symfony dans ce projet

Une seule chose vous concerne : **le conteneur de services**. Quand une classe demande un objet dans son constructeur, Symfony le crée et le lui passe (on dit « l'injecte »). Il crée chaque service **une seule fois** et le partage. C'est configuré dans `config/services.yaml`, et vous n'aurez que quelques lignes à y écrire, données dans les énoncés.
