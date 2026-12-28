STUDENT NAME: RAHEEM NORTEI ADOM
STUDENT ID: 22445246
QUESTION NUMBER: 2

**Product class hierarchy**

```text
                 Product
                    |
          ---------------------
          |                   |
       FoodItem          ElectronicItem
                              |
                          SmartPhone
```

**Attempt to override getSku() in FoodItem**

PHP error:

Cannot override final method Product->getSku()

**Explanation**

The `getSku()` method in the `Product` class is declared `final`. In PHP, a final method cannot be overridden by a subclass.

Therefore, `FoodItem` cannot provide another implementation of `getSku()`. This protects the original implementation in the parent class and ensures that subclasses use the inherited method.

**Why can SmartPhone use `$this->name` but not `$this->sku`?**

The `$name` property is declared `protected` in the `Product` class. Protected properties can be accessed within the declaring class and its subclasses. Since `SmartPhone` inherits indirectly from `Product`, it can access `$this->name`.

However, `$sku` is declared `private`. Private properties can only be accessed directly within the class where they are declared. Therefore, `SmartPhone` cannot access `$this->sku` directly. It must use the public `getSku()` method inherited from `Product`.