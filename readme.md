# Toilet

Crappiest container you ever did see.

### Usage

After installing this library, you can use the container like this

```php
<?php

// Register a class
$_SERVER['toilet'][SomeClassInterface::class] = new SomeClass();

// Retrieve a class, supports auto-building if all dependencies are met!
$_SERVER['toilet'][SomeClassInterface::class];
```

For the ultimate manure worthy experience, you should use the Service Locator pattern, and retrieve services from the container in your methods directly, rather than using it for DI.
