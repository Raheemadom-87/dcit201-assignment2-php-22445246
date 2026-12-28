STUDENT NAME: RAHEEM NORTEI ADOM
STUDENT ID: 22445246
QUESTION NUMBER: 3

**How does checkout() produce different results for each payment object without changing its code?**

The `checkout()` function accepts an object that implements the `PaymentMethod` interface. Different payment classes provide their own implementations of the `getName()` and `getFee()` methods.

When the function calls these methods, PHP executes the implementation belonging to the actual payment object supplied. Consequently, mobile money, card payment, cash payment and bank transfer can produce different results through the same `checkout()` function.

This demonstrates runtime polymorphism because the same function can handle different payment objects without needing to identify their individual classes.

**What would be needed to support a new payment type such as a gift voucher?**

To support a new payment type, I would create a new class that implements the `PaymentMethod` interface. The new class would provide its own implementations of `getName()` and `getFee()`.

The existing `checkout()` function would not need to change because it already accepts any object that implements the `PaymentMethod` interface. This makes the system easier to extend and maintain.
