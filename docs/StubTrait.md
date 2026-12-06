
## Codeception\Test\Feature\Stub



### Usage in Codeception

Since Codeception 2.3.8 this trait is enabled in `\Codeception\Test\Unit` class.

### Usage in PHPUnit

Include this trait into a TestCase to be able to use Stubs and Mocks:

```php
<?php
class MyTest extends \PHPUnit\Framework\TestCase
{
     use Codeception\Test\Feature\Stub;
}
```

#### *public* make($class, array $params = [])

* `template` RealInstanceType of object
* `param ` $class
* `param array` $params - properties and methods to set
* `throws RuntimeException` when class does not exist
* `throws Exception`
* `return MockObject&RealInstanceType` - mock

Instantiates a class without executing a constructor.

Properties and methods can be set as a second parameter.
Even protected and private properties can be set.

``` php
<?php
$this->make('User');
$this->make('User', ['name' => 'davert']);
```

Accepts either name of class or object of that class

``` php
<?php
$this->make(new User, ['name' => 'davert']);
```

To replace method provide its name as a key in second parameter
and its return value or callback function as parameter

``` php
<?php
$this->make('User', ['save' => function () { return true; }]);
$this->make('User', ['save' => true]);
```

#### *public* makeEmpty($class, array $params = [])

* `template` RealInstanceType of object
* `param ` $class
* `param array` $params
* `throws Exception`
* `return MockObject&RealInstanceType`

Instantiates class having all methods replaced with dummies.

Constructor is not triggered.
Properties and methods can be set as a second parameter.
Even protected and private properties can be set.

``` php
<?php
$this->makeEmpty('User');
$this->makeEmpty('User', ['name' => 'davert']);
```

Accepts either name of class or object of that class

``` php
<?php
$this->makeEmpty(new User, ['name' => 'davert']);
```

To replace method provide its name as a key in second parameter
and its return value or callback function as parameter

``` php
<?php
$this->makeEmpty('User', ['save' => function () { return true; }]);
$this->makeEmpty('User', ['save' => true]);
```

#### *public* makeEmptyExcept($class, $method, array $params = [])

* `template` RealInstanceType of object
* `param ` $class
* `param string` $method
* `param array` $params
* `throws Exception`
* `return \PHPUnit\Framework\MockObject\MockObject&RealInstanceType`

Instantiates class having all methods replaced with dummies except one.

Constructor is not triggered.
Properties and methods can be replaced.
Even protected and private properties can be set.

``` php
<?php
$this->makeEmptyExcept('User', 'save');
$this->makeEmptyExcept('User', 'save', ['name' => 'davert']);
```

Accepts either name of class or object of that class

``` php
<?php
$this->makeEmptyExcept(new User, 'save');
```

To replace method provide its name as a key in second parameter
and its return value or callback function as parameter

``` php
<?php
$this->makeEmptyExcept('User', 'save', ['isValid' => function () { return true; }]);
$this->makeEmptyExcept('User', 'save', ['isValid' => true]);
```

#### *public* construct($class, array $constructorParams = [], array $params = [])

* `template` RealInstanceType of object
* `param ` $class
* `param array` $constructorParams
* `param array` $params
* `throws Exception`
* `return MockObject&RealInstanceType`

Instantiates a class instance by running constructor.

Parameters for constructor passed as second argument
Properties and methods can be set in third argument.
Even protected and private properties can be set.

``` php
<?php
$this->construct('User', ['autosave' => false]);
$this->construct('User', ['autosave' => false], ['name' => 'davert']);
```

Accepts either name of class or object of that class

``` php
<?php
$this->construct(new User, ['autosave' => false], ['name' => 'davert']);
```

To replace method provide its name as a key in third parameter
and its return value or callback function as parameter

``` php
<?php
$this->construct('User', [], ['save' => function () { return true; }]);
$this->construct('User', [], ['save' => true]);
```

#### *public* constructEmpty($class, array $constructorParams = [], array $params = [])

* `template` RealInstanceType of object
* `param ` $class
* `param array` $constructorParams
* `param array` $params
* `return MockObject&RealInstanceType`

Instantiates a class instance by running constructor with all methods replaced with dummies.

Parameters for constructor passed as second argument
Properties and methods can be set in third argument.
Even protected and private properties can be set.

``` php
<?php
$this->constructEmpty('User', ['autosave' => false]);
$this->constructEmpty('User', ['autosave' => false], ['name' => 'davert']);
```

Accepts either name of class or object of that class

``` php
<?php
$this->constructEmpty(new User, ['autosave' => false], ['name' => 'davert']);
```

To replace method provide its name as a key in third parameter
and its return value or callback function as parameter

``` php
<?php
$this->constructEmpty('User', array(), array('save' => function () { return true; }));
$this->constructEmpty('User', array(), array('save' => true));
```

**To create a mock, pass `Expected` as the method value:**

```php
<?php
$this->constructEmpty('User', [], [
     'save' => \Codeception\Stub\Expected::once()
]);
```

#### *public* constructEmptyExcept($class, $method, array $constructorParams = [], array $params = [])

* `template` RealInstanceType of object
* `param ` $class
* `param string` $method
* `param array` $constructorParams
* `param array` $params
* `throws \ReflectionException`
* `return MockObject&RealInstanceType`

Instantiates a class instance by running constructor with all methods replaced with dummies, except one.

Parameters for constructor passed as second argument
Properties and methods can be set in third argument.
Even protected and private properties can be set.

``` php
<?php
$this->constructEmptyExcept('User', 'save');
$this->constructEmptyExcept('User', 'save', ['autosave' => false], ['name' => 'davert']);
```

Accepts either name of class or object of that class

``` php
<?php
$this->constructEmptyExcept(new User, 'save', ['autosave' => false], ['name' => 'davert']);
```

To replace method provide its name as a key in third parameter
and its return value or callback function as parameter

``` php
<?php
$this->constructEmptyExcept('User', 'save', [], ['save' => function () { return true; }]);
$this->constructEmptyExcept('User', 'save', [], ['save' => true]);
```


