# Kata Prototype : le panier habituel

**Durée** 10 minutes · sur votre branche du TP 4, ou sur `etape-3` · **Solution** `etape-5`

## Le besoin

Chaque vendredi, Alice commande la même chose : deux reines, avec son code `ETUDIANT`. Pronto lui propose de partir de son **panier habituel** : on le copie, et elle modifie la copie.

```php
$cart = clone $usual;
$cart->add('margherita');
```

```
vendor/bin/phpunit --group prototype   # 1 test sur 2 rouge au départ
```

## 1. Lire l'échec (5 min)

Lancez le test et lisez son message. Ajouter une margherita ou changer de code promo dans la copie ne touche pas au panier habituel. Ajouter une reine, si : pourquoi ?

Indice : regardez ce que contient `$cart->lines`, et ce que `clone` copie.

## 2. Corriger (5 min)

Une seule méthode à écrire, dans `src/Cart.php` :

```php
public function __clone()
{
    // appelée sur la copie, juste après clone
}
```

C'est fini quand `vendor/bin/phpunit --group prototype` est vert.
