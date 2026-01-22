# Design Patterns in PHP

This project demonstrates various design patterns in PHP with practical examples.

## Patterns Included

1. **Decorator Pattern** - Car service shop example
2. **Adapter Pattern** - Book/Kindle reading example
3. **Template Method Pattern** - Sub sandwich shop example
4. **Strategy Pattern** - Logging strategies example
5. **Chain of Responsibility Pattern** - Home security checklist example
6. **Specification Pattern** - Customer business rules example
7. **Observer Pattern** - User login event example

---

# Decorator Pattern

This project demonstrates the **Decorator Pattern** using a car service shop example.

## Overview

The Decorator Pattern allows you to dynamically add responsibilities to objects at runtime by wrapping them with decorator objects. This pattern provides a flexible alternative to subclassing for extending functionality.

## Problem It Solves

Without the decorator pattern, if you wanted to offer different combinations of car services (e.g., Basic Inspection + Oil Change, Basic Inspection + Tire Rotation, Basic Inspection + Oil Change + Tire Rotation), you would need to create a separate class for each combination. This leads to:

- **Exponential class growth**: With 3 services, you'd need 7 classes (2³ - 1 combinations)
- **Hardcoded prices**: Prices are duplicated across multiple classes
- **Maintenance nightmare**: Changing a price requires updating multiple files
- **Violation of Open-Closed Principle**: You're modifying existing code instead of extending it

## Solution: Decorator Pattern

The decorator pattern solves this by:

1. **Base Service**: A concrete class that implements the core functionality (e.g., `BasicInspection`)
2. **Decorators**: Classes that wrap the base service and add additional functionality
3. **Common Interface**: Both base services and decorators implement the same interface (`CarService`)

## Structure

```
CarService (interface)
    ├── getCost()
    └── getDescription()

BasicInspection (concrete component)
    └── implements CarService

OilChange (decorator)
    └── implements CarService
    └── wraps CarService instance

TireRotation (decorator)
    └── implements CarService
    └── wraps CarService instance
```

## Key Components

### 1. CarService Interface
Defines the contract that all services (base and decorators) must implement.

### 2. BasicInspection (Base Service)
The core service that provides basic inspection functionality. Cost: $25

### 3. OilChange (Decorator)
Wraps any `CarService` instance and adds oil change functionality. Additional cost: $29

### 4. TireRotation (Decorator)
Wraps any `CarService` instance and adds tire rotation functionality. Additional cost: $15

## Usage

### Basic Example

```php
// Start with basic inspection
$service = new BasicInspection();
echo $service->getCost(); // 25
echo $service->getDescription(); // "Basic Inspection"

// Add oil change
$service = new OilChange($service);
echo $service->getCost(); // 54 (25 + 29)
echo $service->getDescription(); // "Basic Inspection and Oil Change"

// Add tire rotation
$service = new TireRotation($service);
echo $service->getCost(); // 69 (25 + 29 + 15)
echo $service->getDescription(); // "Basic Inspection and Oil Change and Tire Rotation"
```

### Running the Demo

```bash
php demo.php
```

## Benefits

1. **Flexibility**: Add or remove services dynamically at runtime
2. **No Class Explosion**: Don't need a class for every combination
3. **Single Responsibility**: Each decorator has one job
4. **Open-Closed Principle**: Open for extension, closed for modification
5. **Composition over Inheritance**: Uses composition to add behavior

## Design Principles

### Open-Closed Principle (OCP)
- **Open for extension**: You can add new decorators without modifying existing code
- **Closed for modification**: Existing classes don't need to change

### Single Responsibility Principle (SRP)
- Each decorator is responsible for adding one specific feature
- The base service is responsible only for its core functionality

## When to Use

- When you need to add responsibilities to objects dynamically
- When you want to avoid the complexity of subclassing
- When you need to add/remove features at runtime
- When you have many combinations of features

## When NOT to Use

- When you have a fixed set of combinations (inheritance might be simpler)
- When decorators need to know about each other (breaks encapsulation)
- When the base component is very simple (might be overkill)

## Extending the Pattern

To add a new service, simply create a new decorator class:

```php
class BatteryReplacement implements CarService
{
    protected CarService $service;

    public function __construct(CarService $service)
    {
        $this->service = $service;
    }

    public function getCost()
    {
        return 50 + $this->service->getCost();
    }

    public function getDescription()
    {
        return $this->service->getDescription() . ' and Battery Replacement';
    }
}
```

No need to modify existing code!

---

# Adapter Pattern

This project demonstrates the **Adapter Pattern** using a Book/Kindle reading example.

## Overview

The Adapter Pattern allows incompatible interfaces to work together by converting the interface of a class into another interface that clients expect. It acts as a bridge between two incompatible interfaces, similar to how a physical adapter allows you to plug a device into a different type of outlet.

## Real-World Analogy

- **Digital Camera Memory Card**: A camera saves to a proprietary memory card, but your computer only has USB ports. An adapter converts the memory card interface to USB.
- **Travel Plug Adapter**: When traveling from the US to Europe, you need an adapter because the plug shapes don't match. The adapter translates one interface to another.

## Problem It Solves

Imagine you have:
- A `Person` class that expects objects implementing `BookInterface` (with `open()` and `turnPage()` methods)
- A `Kindle` class from a third-party package with incompatible methods (`turnOn()` and `pressNextButton()`)

Without the adapter pattern, you would need to:
- Modify the `Kindle` class (not possible if it's from a third-party package)
- Modify the `Person` class to handle different interfaces (violates Open-Closed Principle)
- Create duplicate code to handle different book types

## Solution: Adapter Pattern

The adapter pattern solves this by:
1. **Target Interface**: The interface that clients expect (`BookInterface`)
2. **Adaptee**: The incompatible class that needs to be adapted (`Kindle`)
3. **Adapter**: A class that implements the target interface and wraps the adaptee (`KindleAdapter`)

## Structure

```
BookInterface (target interface)
    ├── open()
    └── turnPage()

Book (implements BookInterface)
    └── Direct implementation

Kindle (adaptee - incompatible interface)
    ├── turnOn()
    └── pressNextButton()

KindleAdapter (adapter)
    └── implements BookInterface
    └── wraps Kindle instance
    └── translates BookInterface calls to Kindle methods

Person (client)
    └── depends on BookInterface
```

## Key Components

### 1. BookInterface (Target Interface)
Defines the contract that clients expect. Methods: `open()` and `turnPage()`

### 2. Book (Concrete Implementation)
A paper book that directly implements `BookInterface`. This is the original compatible class.

### 3. Kindle (Adaptee)
A third-party e-reader class with an incompatible interface:
- `turnOn()` instead of `open()`
- `pressNextButton()` instead of `turnPage()`

### 4. KindleAdapter (Adapter)
Wraps a `Kindle` instance and implements `BookInterface`:
- `open()` → calls `kindle->turnOn()`
- `turnPage()` → calls `kindle->pressNextButton()`

### 5. Person (Client)
Depends only on `BookInterface`, making it flexible and reusable. It doesn't need to know about `Kindle` or adapters.

## Usage

### Reading a Paper Book

```php
use Acme\Book;
use Acme\Person;

$book = new Book();
$person = new Person($book);
$person->read();
// Output:
// string(25) "Opening the paper book"
// string(35) "Turning the page of the paper book"
```

### Reading a Kindle (Using Adapter)

```php
use Acme\Kindle;
use Acme\KindleAdapter;
use Acme\Person;

$kindle = new Kindle();
$adapter = new KindleAdapter($kindle);
$person = new Person($adapter);
$person->read();
// Output:
// string(20) "Turning on the Kindle"
// string(40) "Pressing the next button on the Kindle"
```

### Running the Demo

```bash
php adapter_demo.php
```

## Benefits

1. **Reusability**: Existing client code (`Person`) works with new incompatible classes
2. **Separation of Concerns**: Client code doesn't need to know about incompatible interfaces
3. **Open-Closed Principle**: Can add support for new adaptees without modifying client code
4. **Single Responsibility**: Adapter has one job - translate between interfaces
5. **Integration**: Allows integration with third-party libraries without modifying them

## Design Principles

### Open-Closed Principle (OCP)
- **Open for extension**: Can add new adapters for new incompatible classes
- **Closed for modification**: Client code (`Person`) doesn't need to change

### Dependency Inversion Principle (DIP)
- High-level modules (`Person`) depend on abstractions (`BookInterface`), not concrete classes
- Adapters bridge the gap between abstractions and concrete implementations

## When to Use

- When you need to use a class with an incompatible interface
- When integrating third-party libraries with different interfaces
- When you want to reuse existing code with new incompatible classes
- When you need to support multiple implementations of the same concept
- When refactoring legacy code to work with new interfaces

## When NOT to Use

- When you can modify the incompatible class directly (simpler solution)
- When the interfaces are too different (might indicate a design problem)
- When you're over-engineering a simple problem

## Types of Adapters

### Object Adapter (Used in this example)
- Uses composition to wrap the adaptee
- More flexible - can adapt classes and their subclasses
- Can add additional functionality beyond translation

### Class Adapter
- Uses inheritance (not shown here, PHP doesn't support multiple inheritance)
- Less flexible but sometimes simpler

## Extending the Pattern

To add support for another e-reader (e.g., Nook), create a new adapter:

```php
class NookAdapter implements BookInterface
{
    protected Nook $nook;

    public function __construct(Nook $nook)
    {
        $this->nook = $nook;
    }

    public function open()
    {
        return $this->nook->powerOn();
    }

    public function turnPage()
    {
        return $this->nook->swipeNext();
    }
}
```

The `Person` class works with it immediately - no changes needed!

---

# Template Method Pattern

This project demonstrates the **Template Method Pattern** using a sub sandwich shop example.

## Overview

The Template Method Pattern defines the skeleton of an algorithm in a method (the template method), deferring some steps to subclasses. This pattern helps avoid code duplication by allowing subclasses to override specific parts of the algorithm without changing its overall structure.

## Problem It Solves

Imagine you're building a sub sandwich shop application. You have different types of subs (Turkey, Veggie, etc.), and each follows a similar process:

1. Lay bread
2. Add lettuce
3. Add primary toppings (varies by sub type)
4. Add sauces

Without the template method pattern, you would:
- **Duplicate code**: Each sub class would repeat the common steps
- **Maintain multiple places**: Changing the process requires updating every class
- **Risk inconsistencies**: Different subs might follow slightly different processes
- **Violate DRY principle**: Don't Repeat Yourself

## Solution: Template Method Pattern

The template method pattern solves this by:
1. **Abstract Base Class**: Contains the template method that defines the algorithm structure
2. **Common Steps**: Concrete methods in the base class handle shared functionality
3. **Variable Steps**: Abstract methods that subclasses must implement for unique behavior
4. **Subclasses**: Implement only the variable parts, inheriting the rest

## Structure

```
Sub (abstract class)
    ├── make() [template method]
    ├── layBread() [concrete method]
    ├── addLettuce() [concrete method]
    ├── addSauces() [concrete method]
    └── addPrimaryToppings() [abstract method]

TurkeySub (concrete class)
    └── extends Sub
    └── implements addPrimaryToppings()

VeggieSub (concrete class)
    └── extends Sub
    └── implements addPrimaryToppings()
```

## Key Components

### 1. Sub (Abstract Base Class)
- **Template Method (`make()`)**: Defines the algorithm structure by calling steps in order
- **Concrete Methods**: `layBread()`, `addLettuce()`, `addSauces()` - common to all subs
- **Abstract Method**: `addPrimaryToppings()` - must be implemented by subclasses

### 2. TurkeySub (Concrete Subclass)
Implements `addPrimaryToppings()` to add turkey as the primary topping.

### 3. VeggieSub (Concrete Subclass)
Implements `addPrimaryToppings()` to add veggies as the primary topping.

## Usage

### Making a Turkey Sub

```php
$turkeySub = new TurkeySub();
$turkeySub->make();
// Output:
// string(22) "Laying down the bread"
// string(15) "Adding lettuce"
// string(13) "Adding turkey"
// string(14) "Adding sauces"
```

### Making a Veggie Sub

```php
$veggieSub = new VeggieSub();
$veggieSub->make();
// Output:
// string(22) "Laying down the bread"
// string(15) "Adding lettuce"
// string(14) "Adding veggies"
// string(14) "Adding sauces"
```

### Running the Demo

```bash
php template_method_demo.php
```

## Benefits

1. **Code Reuse**: Common steps are defined once in the base class
2. **Consistency**: All subclasses follow the same algorithm structure
3. **Flexibility**: Subclasses can customize specific steps
4. **Maintainability**: Changes to the algorithm structure happen in one place
5. **DRY Principle**: Don't Repeat Yourself - eliminates code duplication

## Design Principles

### Template Method Pattern Principles
- **Inversion of Control**: The base class controls the algorithm flow
- **Hollywood Principle**: "Don't call us, we'll call you" - subclasses don't call the template method
- **Open-Closed Principle**: Open for extension (new subclasses), closed for modification (template method)

### Single Responsibility Principle (SRP)
- Base class: Responsible for defining the algorithm structure
- Subclasses: Responsible for implementing specific steps

## When to Use

- When you have multiple classes that follow similar algorithms with minor variations
- When you want to avoid code duplication across related classes
- When you need to ensure consistent algorithm execution
- When you want to control the algorithm flow from a central location
- When refactoring classes with duplicated code

## When NOT to Use

- When algorithms are completely different (no common structure)
- When there are too many variations (might indicate a design problem)
- When the algorithm changes frequently (might need strategy pattern instead)

## Real-World Applications

### Laravel Authentication Providers
Laravel uses the template method pattern for OAuth authentication providers (GitHub, Twitter, Facebook):
- Abstract `Provider` class defines the authentication workflow
- Common steps: requesting access tokens, fetching users
- Abstract methods: URLs and data mapping (implemented by each provider)

### Framework Hooks
Many frameworks use template methods for lifecycle hooks:
- Abstract controller classes with `beforeAction()` and `afterAction()` hooks
- Database migration classes with `up()` and `down()` methods

## Hook Methods (Advanced)

You can extend the pattern with hook methods - optional steps that subclasses can override:

```php
abstract class Sub
{
    public function make()
    {
        $this->layBread()
            ->addLettuce()
            ->addPrimaryToppings()
            ->addSauces()
            ->addOptionalToppings(); // Hook method
    }

    // Hook method - subclasses can override if needed
    protected function addOptionalToppings()
    {
        // Default: do nothing
        return $this;
    }
}
```

## Extending the Pattern

To add a new sub type (e.g., Ham Sub), simply create a new subclass:

```php
class HamSub extends Sub
{
    protected function addPrimaryToppings()
    {
        var_dump('Adding ham');
        return $this;
    }
}
```

The algorithm structure is automatically inherited - no need to rewrite common steps!

---

# Strategy Pattern

This project demonstrates the **Strategy Pattern** using a logging system example.

## Overview

The Strategy Pattern defines a family of algorithms, encapsulates each one, and makes them interchangeable. By leveraging polymorphism, it enables building loosely coupled applications where components can be swapped at runtime.

## Problem It Solves

Imagine you need to implement logging in your application. There are multiple ways to log data:
- Logging to a file
- Logging to a database
- Sending data to a web service via cURL

Without the strategy pattern, you would:
- **Use conditionals**: `if ($type === 'file') { ... } else if ($type === 'database') { ... }`
- **Tight coupling**: The context class knows about all logging implementations
- **Hard to extend**: Adding a new logging method requires modifying existing code
- **Violate Open-Closed Principle**: Code is not open for extension without modification

## Solution: Strategy Pattern

The strategy pattern solves this by:
1. **Strategy Interface**: Defines the contract that all algorithms must follow (`Logger`)
2. **Concrete Strategies**: Each algorithm is encapsulated in its own class (`LogToFile`, `LogToDatabase`, `LogToWebService`)
3. **Context Class**: Uses a strategy through the interface (`App`)
4. **Runtime Selection**: Strategies can be swapped at runtime

## Structure

```
Logger (interface)
    └── log($data)

LogToFile (concrete strategy)
    └── implements Logger

LogToDatabase (concrete strategy)
    └── implements Logger

LogToWebService (concrete strategy)
    └── implements Logger

App (context)
    └── uses Logger interface
    └── can swap strategies at runtime
```

## Key Components

### 1. Logger Interface (Strategy Interface)
Defines the contract that all logging strategies must implement. Method: `log($data)`

### 2. LogToFile (Concrete Strategy)
Implements logging to a file system.

### 3. LogToDatabase (Concrete Strategy)
Implements logging to a database.

### 4. LogToWebService (Concrete Strategy)
Implements logging by sending data to a web service via cURL.

### 5. App (Context Class)
Uses a `Logger` strategy through the interface. Can accept any implementation and swap strategies at runtime.

## Usage

### Using Default Strategy

```php
use App;
use LogToFile;

// Uses default LogToFile strategy
$app = new App();
$app->log('Some information');
// Output: string(30) "Log data to file: Some information"
```

### Using Different Strategies

```php
use App;
use LogToDatabase;
use LogToWebService;

// Use database logging
$app = new App(new LogToDatabase());
$app->log('User logged in');
// Output: string(35) "Log data to database: User logged in"

// Use web service logging
$app = new App(new LogToWebService());
$app->log('API request received');
// Output: string(40) "Log data to web service: API request received"
```

### Swapping Strategies at Runtime

```php
// Start with file logging
$app = new App(new LogToFile());
$app->log('First entry');

// Switch to database logging
$app = new App(new LogToDatabase());
$app->log('Second entry');
```

### Running the Demo

```bash
php strategy_demo.php
```

## Benefits

1. **Interchangeability**: Algorithms can be swapped at runtime
2. **Loose Coupling**: Context class doesn't depend on concrete strategies
3. **Open-Closed Principle**: Add new strategies without modifying existing code
4. **Single Responsibility**: Each strategy class has one job
5. **Eliminates Conditionals**: No need for if/else chains to select algorithms
6. **Testability**: Easy to mock strategies for testing

## Design Principles

### Open-Closed Principle (OCP)
- **Open for extension**: Can add new strategies without modifying existing code
- **Closed for modification**: Context class and existing strategies don't need to change

### Dependency Inversion Principle (DIP)
- High-level modules (`App`) depend on abstractions (`Logger`), not concrete classes
- Strategies depend on the same abstraction

### Single Responsibility Principle (SRP)
- Each strategy class is responsible for one algorithm
- Context class is responsible for using a strategy

## When to Use

- When you have multiple ways to perform the same task
- When you want to avoid conditional statements for algorithm selection
- When algorithms should be interchangeable at runtime
- When you want to isolate algorithm implementation details
- When you need to add new algorithms frequently

## When NOT to Use

- When you have only one way to perform a task (overkill)
- When algorithms are too simple (might be over-engineering)
- When strategies need to know about each other (breaks encapsulation)

## Strategy Pattern vs. Template Method Pattern

| Aspect | Strategy Pattern | Template Method Pattern |
|--------|------------------|------------------------|
| **Structure** | Composition (has-a) | Inheritance (is-a) |
| **Flexibility** | Algorithms completely different | Algorithms share structure |
| **Runtime** | Can swap strategies at runtime | Algorithm structure fixed at compile time |
| **Use Case** | Multiple unrelated algorithms | Similar algorithms with variations |

## Real-World Applications

### Laravel Mail Drivers
Laravel's mail system uses the strategy pattern:
- **SMTP Transport**: Sends via SMTP server
- **Mailgun Transport**: Sends via Mailgun API
- **Mandrill Transport**: Sends via Mandrill API
- **Log Transport**: Logs mail instead of sending

The application code doesn't change when switching mail drivers - just the configuration.

### Payment Processing
Different payment gateways (Stripe, PayPal, Square) can be implemented as strategies:
- All implement a `PaymentGateway` interface
- Context class can swap payment methods at runtime
- Easy to add new payment providers

### Sorting Algorithms
Different sorting algorithms (QuickSort, MergeSort, BubbleSort) can be strategies:
- All implement a `Sorter` interface
- Can choose algorithm based on data size or type
- Easy to benchmark different algorithms

## Extending the Pattern

To add a new logging strategy (e.g., LogToCloud), simply create a new class:

```php
class LogToCloud implements Logger
{
    public function log($data)
    {
        var_dump('Log data to cloud: ' . $data);
    }
}
```

Then use it:

```php
$app = new App(new LogToCloud());
$app->log('Cloud log entry');
```

No need to modify the `App` class or existing strategies!

## Advanced: Strategy with Configuration

You can enhance the context class to support strategy configuration:

```php
class App
{
    protected Logger $logger;

    public function __construct(Logger $logger = null)
    {
        $this->logger = $logger ?? new LogToFile();
    }

    public function setLogger(Logger $logger)
    {
        $this->logger = $logger;
        return $this;
    }

    public function log($data)
    {
        $this->logger->log($data);
    }
}

// Usage
$app = new App();
$app->setLogger(new LogToDatabase())->log('Data');
```

This allows changing strategies without creating a new `App` instance.

---

# Chain of Responsibility Pattern

This project demonstrates the **Chain of Responsibility Pattern** using a home security checklist example.

## Overview

The Chain of Responsibility Pattern allows chaining object calls, where each object can either handle the request or pass it along the chain to the next object. This lets clients make requests without knowing how they will be handled or which object will handle them.

## Problem It Solves

Imagine you need to perform several checks before leaving your house:
- Is the alarm on?
- Are the lights off?
- Are the doors locked?

Without the chain of responsibility pattern, you would:
- **Tight coupling**: The client code needs to know about all checkers
- **Rigid structure**: Hard to add, remove, or reorder checks
- **Complex conditionals**: Multiple if/else statements to handle different scenarios
- **Violation of Single Responsibility**: One class handling all checks

## Solution: Chain of Responsibility Pattern

The chain of responsibility pattern solves this by:
1. **Abstract Handler**: Base class (`HomeChecker`) that manages the chain
2. **Concrete Handlers**: Each checker (`Locks`, `Lights`, `Alarm`) handles one responsibility
3. **Chain Linking**: Handlers are linked together using `succeedWith()`
4. **Request Passing**: Each handler decides to handle or pass to the next

## Structure

```
HomeStatus (request object)
    ├── alarmOn
    ├── lightsOff
    └── doorsLocked

HomeChecker (abstract handler)
    ├── successor (next handler)
    ├── check() [abstract method]
    ├── succeedWith() [set next handler]
    └── next() [pass to next handler]

Locks (concrete handler)
    └── extends HomeChecker
    └── checks doorsLocked

Lights (concrete handler)
    └── extends HomeChecker
    └── checks lightsOff

Alarm (concrete handler)
    └── extends HomeChecker
    └── checks alarmOn
```

## Key Components

### 1. HomeStatus (Request Object)
Represents the current state of the home. This object is passed through the chain.

### 2. HomeChecker (Abstract Handler)
- Manages the chain through `successor` property
- Defines `check()` method that subclasses must implement
- Provides `succeedWith()` to link handlers
- Provides `next()` to pass request along the chain

### 3. Locks (Concrete Handler)
Checks if doors are locked. Throws exception if not, otherwise passes to next handler.

### 4. Lights (Concrete Handler)
Checks if lights are off. Throws exception if not, otherwise passes to next handler.

### 5. Alarm (Concrete Handler)
Checks if alarm is set. Throws exception if not, otherwise passes to next handler.

## Usage

### Setting Up the Chain

```php
use Locks;
use Lights;
use Alarm;

// Create handlers
$locks = new Locks();
$lights = new Lights();
$alarm = new Alarm();

// Link the chain: Locks -> Lights -> Alarm
$locks->succeedWith($lights);
$lights->succeedWith($alarm);
```

### Running the Chain

```php
use HomeStatus;

// Create home status
$status = new HomeStatus();
$status->alarmOn = true;
$status->lightsOff = true;
$status->doorsLocked = true;

// Start the chain from the first handler
$locks->check($status);
// If all checks pass, no exception is thrown
```

### Handling Failures

```php
try {
    $status = new HomeStatus();
    $status->doorsLocked = false; // Problem!
    
    $locks->check($status);
    echo "All checks passed!\n";
} catch (Exception $e) {
    echo $e->getMessage(); // "The doors are not locked. Abort!"
}
```

### Running the Demo

```bash
php chain_of_responsibility_demo.php
```

## Benefits

1. **Loose Coupling**: Client only knows about the first handler
2. **Flexibility**: Easy to add, remove, or reorder handlers
3. **Single Responsibility**: Each handler has one job
4. **Dynamic Chain**: Chain can be built at runtime
5. **Request Handling**: Multiple handlers can process the same request
6. **Early Termination**: Handlers can stop the chain by not calling `next()`

## Design Principles

### Single Responsibility Principle (SRP)
- Each handler is responsible for one specific check
- Handlers don't know about each other

### Open-Closed Principle (OCP)
- **Open for extension**: Can add new handlers without modifying existing ones
- **Closed for modification**: Existing handlers don't need to change

### Separation of Concerns
- Chain construction is separate from handler logic
- Request object is separate from handlers

## When to Use

- When multiple objects can handle a request, but the handler is unknown
- When you want to decouple the sender and receiver of a request
- When you need to process requests in a specific order
- When you want to add or remove handlers dynamically
- When handlers should be able to stop processing

## When NOT to Use

- When you know exactly which handler should process the request
- When handlers need to know about each other
- When the chain order is critical and shouldn't change

## Chain of Responsibility vs. Decorator Pattern

| Aspect | Chain of Responsibility | Decorator Pattern |
|--------|-------------------------|-------------------|
| **Purpose** | Pass request until handled | Add responsibilities |
| **Structure** | Linear chain | Wrapping layers |
| **Request** | Usually modified | Usually enhanced |
| **Termination** | Can stop at any handler | Processes all decorators |
| **Use Case** | Request handling | Feature composition |

## Real-World Applications

### Middleware in Web Frameworks
Laravel, Express.js, and other frameworks use chain of responsibility for middleware:
- Request passes through multiple middleware handlers
- Each middleware can modify the request or stop processing
- Middleware can be added/removed without changing others

### Event Handling
GUI frameworks use chains for event handling:
- Events bubble through handlers
- First handler that can process the event stops the chain
- Allows flexible event routing

### Validation Chains
Form validation systems:
- Multiple validators check different rules
- First failure stops the chain
- Easy to add new validation rules

### Logging Chains
Logging systems can chain handlers:
- Console logger -> File logger -> Database logger
- Each handler processes the log entry
- Can stop at any point if needed

## Extending the Pattern

To add a new checker (e.g., Windows), simply create a new handler:

```php
class Windows extends HomeChecker
{
    public function check(HomeStatus $home)
    {
        if (!$home->windowsClosed) {
            throw new Exception('The windows are not closed. Abort!');
        }
        
        $this->next($home);
    }
}
```

Then add it to the chain:

```php
$windows = new Windows();
$locks->succeedWith($windows);
$windows->succeedWith($lights);
// Chain: Locks -> Windows -> Lights -> Alarm
```

No need to modify existing handlers!

## Advanced: Optional Handlers

You can create handlers that don't always stop the chain:

```php
class OptionalCheck extends HomeChecker
{
    public function check(HomeStatus $home)
    {
        if ($home->someCondition) {
            // Do something but don't stop the chain
            echo "Optional check passed\n";
        }
        
        // Always pass to next handler
        $this->next($home);
    }
}
```

## Advanced: Chain Builder

You can create a builder to simplify chain construction:

```php
class ChainBuilder
{
    protected ?HomeChecker $first = null;
    protected ?HomeChecker $last = null;

    public function add(HomeChecker $handler)
    {
        if ($this->first === null) {
            $this->first = $handler;
        }
        
        if ($this->last !== null) {
            $this->last->succeedWith($handler);
        }
        
        $this->last = $handler;
        return $this;
    }

    public function build()
    {
        return $this->first;
    }
}

// Usage
$chain = (new ChainBuilder())
    ->add(new Locks())
    ->add(new Lights())
    ->add(new Alarm())
    ->build();

$chain->check($status);
```

---

# Specification Pattern

This project demonstrates the **Specification Pattern** using customer business rules example.

## Overview

The Specification Pattern allows you to take any business rule and elevate it to a first-class citizen by encapsulating it in its own class. This pattern is useful when you need extra flexibility in applying business rules across your application.

## Problem It Solves

Consider the business rule "customer is gold." You might be tempted to add a method directly to the Customer class:

```php
class Customer
{
    public function isGold(): bool
    {
        return $this->type === 'gold';
    }
}
```

This approach has limitations:
- **Model clutter**: Models become bloated with many business rule methods
- **Reusability**: Rules can't be easily reused in repositories or queries
- **Testability**: Hard to test business rules independently
- **Composition**: Difficult to combine multiple rules
- **Separation of concerns**: Business rules mixed with model logic

## Solution: Specification Pattern

The specification pattern solves this by:
1. **Specification Interface**: Defines the contract (`isSatisfiedBy()`)
2. **Concrete Specifications**: Each business rule is a separate class
3. **Separation**: Business rules are separated from models
4. **Reusability**: Specifications can be used anywhere
5. **Composability**: Specifications can be combined

## Structure

```
Specification (interface)
    └── isSatisfiedBy($item): bool

CustomerIsGold (concrete specification)
    └── implements Specification
    └── checks if customer type is 'gold'

CustomerIsSilver (concrete specification)
    └── implements Specification
    └── checks if customer type is 'silver'

CustomerRepository
    └── findBySpecification(Specification)
    └── applies specification to filter customers
```

## Key Components

### 1. Specification Interface
Defines the contract that all specifications must implement. Method: `isSatisfiedBy($item): bool`

### 2. CustomerIsGold (Concrete Specification)
Encapsulates the rule: "A customer is gold if their type is 'gold'"

### 3. CustomerIsSilver (Concrete Specification)
Encapsulates the rule: "A customer is silver if their type is 'silver'"

### 4. CustomerRepository
Demonstrates how specifications can be used with repositories to filter collections or database queries.

## Usage

### Basic Specification Usage

```php
use Customer;
use CustomerIsGold;

$customer = new Customer('gold');
$spec = new CustomerIsGold();

if ($spec->isSatisfiedBy($customer)) {
    echo "Customer is gold";
}
```

### Using Specification in Conditional Logic

```php
$customer = new Customer('gold');
$spec = new CustomerIsGold();

if ($spec->isSatisfiedBy($customer)) {
    // Apply gold customer benefits
    applyGoldBenefits($customer);
} else {
    // Apply standard benefits
    applyStandardBenefits($customer);
}
```

### Using Specification with Repository

```php
use CustomerRepository;
use CustomerIsGold;

$repository = new CustomerRepository();
$goldSpec = new CustomerIsGold();

// Find all gold customers
$goldCustomers = $repository->findBySpecification($goldSpec);

foreach ($goldCustomers as $customer) {
    echo $customer->getType() . "\n";
}
```

### Running the Demo

```bash
php specification_demo.php
```

## Benefits

1. **Separation of Concerns**: Business rules are separated from models
2. **Reusability**: Rules can be used across the application
3. **Testability**: Rules can be tested independently
4. **Repository Integration**: Rules can be used in queries without duplication
5. **Composability**: Rules can be combined (AND, OR, NOT operations)
6. **Clarity**: Business rules are explicit and self-documenting
7. **Flexibility**: Easy to add, modify, or remove rules

## Design Principles

### Single Responsibility Principle (SRP)
- Each specification is responsible for one business rule
- Models are responsible for data, not business logic

### Open-Closed Principle (OCP)
- **Open for extension**: Can add new specifications without modifying existing code
- **Closed for modification**: Models and repositories don't need to change

### Separation of Concerns
- Business rules are separate from domain models
- Rules can evolve independently

## When to Use

- When business rules are complex and reused
- When rules need to be applied in repositories/queries
- When you want to avoid cluttering models with rule methods
- When rules need to be tested independently
- When rules need to be composed together
- When rules might change frequently

## When NOT to Use

- For simple, straightforward rules that are only used once
- When rules are tightly coupled to a single model
- When over-engineering would add unnecessary complexity
- For rules that are unlikely to be reused

## Specification Pattern vs. Direct Methods

| Aspect | Specification Pattern | Direct Methods |
|--------|---------------------|----------------|
| **Reusability** | High - can be used anywhere | Low - tied to model |
| **Testability** | Easy to test independently | Requires model instance |
| **Repository Usage** | Can filter queries | Need to duplicate logic |
| **Composition** | Easy to combine rules | Difficult |
| **Simplicity** | More complex | Simpler |
| **When to Use** | Complex/reused rules | Simple, one-off rules |

## Real-World Applications

### E-Commerce
- Product specifications: `ProductIsInStock`, `ProductIsOnSale`, `ProductMatchesCategory`
- Order specifications: `OrderIsPending`, `OrderIsShipped`, `OrderIsOverAmount`

### User Management
- User specifications: `UserIsActive`, `UserHasPermission`, `UserIsVerified`
- Role specifications: `UserIsAdmin`, `UserIsModerator`

### Financial Systems
- Account specifications: `AccountIsActive`, `AccountHasBalance`, `AccountIsOverdrawn`
- Transaction specifications: `TransactionIsPending`, `TransactionIsCleared`

## Advanced: Composing Specifications

You can create composite specifications using logical operators:

```php
class AndSpecification implements Specification
{
    protected Specification $spec1;
    protected Specification $spec2;

    public function __construct(Specification $spec1, Specification $spec2)
    {
        $this->spec1 = $spec1;
        $this->spec2 = $spec2;
    }

    public function isSatisfiedBy($item): bool
    {
        return $this->spec1->isSatisfiedBy($item) 
            && $this->spec2->isSatisfiedBy($item);
    }
}

class OrSpecification implements Specification
{
    protected Specification $spec1;
    protected Specification $spec2;

    public function __construct(Specification $spec1, Specification $spec2)
    {
        $this->spec1 = $spec1;
        $this->spec2 = $spec2;
    }

    public function isSatisfiedBy($item): bool
    {
        return $this->spec1->isSatisfiedBy($item) 
            || $this->spec2->isSatisfiedBy($item);
    }
}

class NotSpecification implements Specification
{
    protected Specification $spec;

    public function __construct(Specification $spec)
    {
        $this->spec = $spec;
    }

    public function isSatisfiedBy($item): bool
    {
        return !$this->spec->isSatisfiedBy($item);
    }
}

// Usage
$goldOrSilver = new OrSpecification(
    new CustomerIsGold(),
    new CustomerIsSilver()
);

$customers = $repository->findBySpecification($goldOrSilver);
```

## Advanced: Specification Builder

You can create a fluent interface for building complex specifications:

```php
class SpecificationBuilder
{
    protected array $specs = [];

    public function isGold()
    {
        $this->specs[] = new CustomerIsGold();
        return $this;
    }

    public function isSilver()
    {
        $this->specs[] = new CustomerIsSilver();
        return $this;
    }

    public function build(): Specification
    {
        if (count($this->specs) === 1) {
            return $this->specs[0];
        }
        
        return new AndSpecification(...$this->specs);
    }
}

// Usage
$spec = (new SpecificationBuilder())
    ->isGold()
    ->build();
```

## Extending the Pattern

To add a new specification (e.g., CustomerIsBronze), simply create a new class:

```php
class CustomerIsBronze implements Specification
{
    public function isSatisfiedBy($customer): bool
    {
        return $customer->getType() === 'bronze';
    }
}
```

Then use it:

```php
$bronzeSpec = new CustomerIsBronze();
$bronzeCustomers = $repository->findBySpecification($bronzeSpec);
```

No need to modify existing code!

## Database Query Extension

The specification pattern can be extended to work efficiently with database queries, not just in-memory collections. This is especially important for large datasets where loading all records into memory would be inefficient.

### DatabaseSpecification Interface

Extend specifications to support database queries by implementing `DatabaseSpecification`:

```php
interface DatabaseSpecification extends Specification
{
    public function apply($query);
}
```

### Updated Specification Classes

Specifications can implement both interfaces to support both in-memory and database filtering:

```php
class CustomerIsGold implements DatabaseSpecification
{
    // In-memory filtering
    public function isSatisfiedBy($customer): bool
    {
        return $customer->getType() === 'gold';
    }

    // Database query filtering
    public function apply($pdo, string $tableName = 'customers'): string
    {
        return "type = 'gold'";
    }
}
```

### Repository with Database Support

The repository can detect database specifications and use them for efficient querying:

```php
public function findBySpecification(Specification $specification): array
{
    // Use database query if available and specification supports it
    if ($this->useDatabase && $specification instanceof DatabaseSpecification) {
        return $this->findByDatabaseSpecification($specification);
    }
    
    // Fall back to in-memory filtering
    return array_filter(
        $this->customers,
        fn($customer) => $specification->isSatisfiedBy($customer)
    );
}

protected function findByDatabaseSpecification(DatabaseSpecification $specification): array
{
    $whereClause = $specification->apply($this->pdo);
    $sql = "SELECT id, name, type FROM customers WHERE {$whereClause}";
    
    $stmt = $this->pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Convert rows to Customer objects
    return array_map(fn($row) => new Customer($row['type']), $rows);
}
```

### Usage with Database

```php
use Database;
use CustomerRepository;
use CustomerIsGold;

// Set up database
Database::reset();

// Create repository with database support
$repository = new CustomerRepository(true); // Use database

// Find gold customers - filters at database level
$goldSpec = new CustomerIsGold();
$goldCustomers = $repository->findBySpecification($goldSpec);
```

### Running the Database Demo

```bash
php database_specification_demo.php
```

### Benefits of Database Query Extension

1. **Performance**: Filters at database level, not in memory
2. **Scalability**: Works efficiently with large datasets
3. **Index Usage**: Can leverage database indexes
4. **Network Efficiency**: Only transfers matching records
5. **Consistency**: Same specification logic for both in-memory and database

### In-Memory vs. Database Filtering

| Aspect | In-Memory Filtering | Database Filtering |
|--------|-------------------|-------------------|
| **Performance** | Loads all records | Filters at DB level |
| **Memory Usage** | High (all records) | Low (only matches) |
| **Scalability** | Poor for large datasets | Excellent |
| **Use Case** | Small collections | Large datasets |
| **SQL Generated** | N/A | `WHERE type = 'gold'` |

### Real-World Example: Laravel Eloquent

Laravel's Eloquent ORM uses a similar approach:

```php
// Specification applies to query builder
class CustomerIsGoldSpecification
{
    public function apply($query)
    {
        return $query->where('type', 'gold');
    }
}

// Repository uses specification
public function findBySpecification($specification)
{
    $query = Customer::query();
    $query = $specification->apply($query);
    return $query->get();
}
```

This allows specifications to work seamlessly with database queries while maintaining the same business rule logic.

---

# Observer Pattern

This project demonstrates the **Observer Pattern** using a user login event example.

## Overview

The Observer Pattern establishes a one-to-many relationship so that when one object (the subject) changes, its dependencies (observers) are immediately notified and can respond to the event. This pattern promotes flexibility and better adherence to the Single Responsibility Principle by decoupling objects.

## Problem It Solves

Imagine you have a `Login` class that needs to perform multiple actions when a user logs in:
- Log the login event
- Send an email notification
- Update reporting statistics
- Clear cache
- etc.

Without the observer pattern, you would:
- **Tight coupling**: The Login class would need to know about all these actions
- **Violation of SRP**: Login class would have multiple responsibilities
- **Hard to extend**: Adding new actions requires modifying the Login class
- **Difficult to test**: Hard to test login logic independently

## Solution: Observer Pattern

The observer pattern solves this by:
1. **Subject Interface**: Defines methods to attach, detach, and notify observers
2. **Observer Interface**: Defines the contract for objects that react to changes
3. **Subject Implementation**: Maintains a list of observers and notifies them
4. **Observer Implementations**: Each observer handles one specific reaction
5. **Decoupling**: Subject doesn't need to know about concrete observer implementations

## Structure

```
Subject (interface)
    ├── attach(Observer)
    ├── detach(index)
    └── notify()

Observer (interface)
    └── handle()

Login (concrete subject)
    └── implements Subject
    └── maintains observers array
    └── notifies observers on fire()

LogHandler (concrete observer)
    └── implements Observer
    └── handles logging

EmailNotifier (concrete observer)
    └── implements Observer
    └── handles email sending

LoginReporter (concrete observer)
    └── implements Observer
    └── handles reporting
```

## Key Components

### 1. Subject Interface
Defines the contract for objects that can be observed:
- `attach()`: Add an observer
- `detach()`: Remove an observer
- `notify()`: Notify all observers

### 2. Observer Interface
Defines the contract for objects that observe subjects:
- `handle()`: React to the notification

### 3. Login (Concrete Subject)
Implements `Subject` and maintains a list of observers. When `fire()` is called, it notifies all observers.

### 4. LogHandler (Concrete Observer)
Handles logging when a login event occurs.

### 5. EmailNotifier (Concrete Observer)
Sends email notifications when a login event occurs.

### 6. LoginReporter (Concrete Observer)
Performs reporting when a login event occurs.

## Usage

### Basic Usage

```php
use Login;
use LogHandler;
use EmailNotifier;

$login = new Login();
$login->attach(new LogHandler());
$login->attach(new EmailNotifier());

// When login fires, both observers are notified
$login->fire();
```

### Attaching Multiple Observers

```php
// Attach individually
$login->attach(new LogHandler());
$login->attach(new EmailNotifier());
$login->attach(new LoginReporter());

// Or attach as an array
$login->attach([
    new LogHandler(),
    new EmailNotifier(),
    new LoginReporter()
]);
```

### Detaching Observers

```php
// Attach observers
$login->attach(new LogHandler());
$login->attach(new EmailNotifier());

// Detach observer at index 1
$login->detach(1);

// Now only LogHandler will be notified
$login->fire();
```

### Running the Demo

```bash
php observer_demo.php
```

## Benefits

1. **Loose Coupling**: Subject doesn't depend on concrete observer classes
2. **Dynamic Relationships**: Observers can be added/removed at runtime
3. **Single Responsibility**: Each observer has one job
4. **Open-Closed Principle**: Add new observers without modifying subject
5. **Flexibility**: Multiple reactions to a single event
6. **Maintainability**: Easy to add, remove, or modify observers

## Design Principles

### Single Responsibility Principle (SRP)
- Subject is responsible for notifying observers
- Each observer is responsible for one specific reaction

### Open-Closed Principle (OCP)
- **Open for extension**: Can add new observers without modifying subject
- **Closed for modification**: Subject doesn't need to change

### Dependency Inversion Principle (DIP)
- Subject depends on Observer abstraction, not concrete classes
- Observers depend on Subject abstraction

## When to Use

- When an object needs to notify multiple other objects about changes
- When the number of observers is unknown or may change
- When you want to decouple the subject from its observers
- When you need a flexible event-driven architecture
- When you want to avoid tight coupling between objects

## When NOT to Use

- When there's only one observer (might be overkill)
- When the subject and observer are tightly coupled anyway
- When performance is critical (notification overhead)
- When order of notification matters significantly

## Observer Pattern vs. Dependency Injection

| Aspect | Observer Pattern | Dependency Injection |
|--------|-----------------|---------------------|
| **Coupling** | Loose | Explicit |
| **Flexibility** | High - dynamic | Lower - compile-time |
| **Use Case** | Event-driven | Dependency management |
| **Relationships** | One-to-many | One-to-one |
| **Runtime** | Can add/remove | Fixed at construction |

## Real-World Applications

### Laravel Event System
Laravel implements the observer pattern through its event system:

```php
// Listen for events
Event::listen('user.login', function () {
    var_dump('Fire off an email');
});

Event::listen('user.login', function () {
    var_dump('Do some reporting');
});

// Trigger event
event('user.login');
```

### Model Events
Laravel models use observers for lifecycle events:
- `creating`, `created`
- `updating`, `updated`
- `deleting`, `deleted`

### GUI Frameworks
User interface frameworks use observers for:
- Button click events
- Form submission events
- Window resize events

### Publish-Subscribe Systems
Message queues and event buses use observer-like patterns:
- Publishers emit events
- Subscribers listen for events
- Decoupled communication

## Advanced: Observer with Event Data

You can extend observers to receive event data:

```php
interface Observer
{
    public function handle($event = null);
}

class EmailNotifier implements Observer
{
    public function handle($event = null)
    {
        if ($event instanceof LoginEvent) {
            var_dump('Sending email to: ' . $event->getUser()->getEmail());
        }
    }
}

// Subject passes event data
public function notify()
{
    $event = new LoginEvent($this->user);
    foreach ($this->observers as $observer) {
        $observer->handle($event);
    }
}
```

## Advanced: Priority-Based Observers

You can implement priority-based notification:

```php
class Login implements Subject
{
    protected array $observers = [];

    public function attach(Observer $observer, int $priority = 0)
    {
        $this->observers[] = [
            'observer' => $observer,
            'priority' => $priority
        ];
        
        // Sort by priority (higher priority first)
        usort($this->observers, fn($a, $b) => $b['priority'] <=> $a['priority']);
    }

    public function notify()
    {
        foreach ($this->observers as $item) {
            $item['observer']->handle();
        }
    }
}
```

## Extending the Pattern

To add a new observer (e.g., CacheClearer), simply create a new class:

```php
class CacheClearer implements Observer
{
    public function handle()
    {
        var_dump('Clearing user cache');
    }
}
```

Then attach it:

```php
$login->attach(new CacheClearer());
```

No need to modify the `Login` class!
