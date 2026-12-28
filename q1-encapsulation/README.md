 STUDENT NAME: RAHEEM NORTEI ADOM
 STUDENT ID: 22445246
 QUESTION NUMBER: 1

**Explain the difference between private and readonly.**

The `private` and `readonly` keywords serve different purposes in PHP. The `private` access modifier controls the visibility of a property, allowing it to be accessed directly only within the class where it is declared.

The `readonly` keyword prevents a property from being reassigned after it has been initialized. However, it does not necessarily restrict access to the property.

**Why is `$studentId` public and readonly while `$scores` is private?**

The `$studentId` property is declared public and readonly because it should be accessible from outside the class but must not be changed after the student record has been created.

The `$scores` property is private because scores should only be added through the `addScore()` method. This ensures that every score is validated before being stored and prevents direct modifications that could violate the class rules.
