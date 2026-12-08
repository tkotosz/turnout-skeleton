# A Turnout application

An application written as one pipeline, from the request to the response: its routes are tried in
turn, a route's steps do the work, and every error on the way is answered. PHPStan checks that no
error is left unanswered. The framework draws the application, and replays the runs it kept.

## Running it

```sh
vendor/bin/turnout serve     # http://127.0.0.1:8000/hello/ada
vendor/bin/turnout view      # http://127.0.0.1:8070: the application drawn, and the runs kept
vendor/bin/turnout view --editor vscode   # the same, a step's file opening in VS Code (or zed, phpstorm)
```

Every request's run is kept in `var/traces`, 200 at most, with its values (requests and
responses as data), anything named like a secret (`password`, `token`, `Authorization`,
`Cookie`, …) kept as `***`. That suits development. In production, keep only the runs where
something broke and leave values out: `new Traces(…, Keep::Failures)` in `config/services.php`.

## Where things go

```text
public/index.php        the front controller: boots the project, answers the request (not edited)
config/services.php     the application's class, and how to build what the container can't
src/Api.php             the application: its routes, then the errors they give, answered
src/Hello/SayHello.php  a route: GET /hello/{name}
src/Hello/Greet.php     its step: the greeting
tests/ApiTest.php       requests answered through the kernel
```

The container builds every class from its constructor: a parameter typed with a class or an
interface gets the container's entry for that type, and any other parameter its default value.
`config/services.php` defines the rest: an interface's class, and a class built from settings.

## Adding a route

1. Write the route as a class, beside the code it uses (`src/Users/ShowUser.php`). `__invoke()`
   returns its flow: the route (`Route::get('/users/{name}')`), then its steps named by class
   (`->pipe(FindUser::class)`).
2. Write the steps it needs, each a small class taking a value and returning the next one, or a
   domain error. What a step needs comes in through its constructor: the container makes it.
3. Name the route in `src/Api.php`, in `choose`.
4. Answer the domain errors it can give: a `->pipeError(...)` in `src/Api.php`, or in the route
   when only that route gives them. PHPStan names any error left.

## Checking it

```sh
vendor/bin/phpunit           # the tests
vendor/bin/phpstan analyse   # level max, with Turnout's extension: errors left, routes' parameters
```

See Turnout's documentation, starting with "A project", for the kernel, the container, routes,
responses and tracing.
