# A Turnout application

An application written as one pipeline, from the request to the response: its routes are tried in
turn, a route's steps do the work, and every error on the way is answered. PHPStan checks that no
error is left unanswered. Its console commands are pipelines too. The framework draws the
application and the commands, and replays the runs it kept.

## Running it

```sh
vendor/bin/turnout serve     # http://127.0.0.1:8000/hello/ada
vendor/bin/turnout view      # http://127.0.0.1:8070: the application drawn, and the runs kept
vendor/bin/turnout view --editor vscode   # the same, a step's file opening in VS Code (or zed, phpstorm)
vendor/bin/turnout list      # the framework's tools and the application's console commands
vendor/bin/turnout app:hello ada          # Hello, ada!
vendor/bin/turnout app:hello ada --steps  # the same, the pipeline's steps shown as they run
```

Where it runs is `APP_ENV`: `.env` (committed) says `dev`; a machine's own settings go in
`.env.local` (not committed), and a server sets real environment variables, which always win.
With no `APP_ENV`, it is `prod`.

In development every request's and command's run is kept in `var/traces`, 200 at most, with its
values (requests and responses as data), anything named like a secret (`password`, `token`,
`Authorization`, `Cookie`, …) kept as `***`. Elsewhere only the runs where something broke are
kept, without values. What breaks is also logged, a line on the error output. Both are set in
`config/services.php`.

## Where things go

```text
.env                    where it runs (APP_ENV=dev); .env.local for a machine's own settings
public/index.php        the front controller: boots the project, answers the request (not edited)
config/services.php     the application's and the commands' classes, and how to build what the container can't
src/Api.php             the application: its routes, then the errors they give, answered
src/Cli.php             the console commands, listed
src/Hello/SayHello.php  a route: GET /hello/{name}
src/Hello/Greet.php     its step: the greeting
src/Hello/HelloCommand.php  a console command: app:hello [name]
src/Hello/HelloInput.php    its input: the arguments and options
src/Hello/Welcome.php       its step: the greeting, as a line
tests/ApiTest.php       requests answered through the kernel
tests/CliTest.php       command lines run through the kernel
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

## Adding a console command

1. Write its input class: the constructor's parameters are the arguments and options, marked
   `#[Argument]` or `#[Option]` (Symfony's attributes; `NoInput` when it takes none).
2. Write the command as a class marked `#[Command('group:name', 'what it does')]`. `__invoke()`
   returns its flow from the input class, its steps named by class, ending with an `Outcome`:
   what to print, and the exit code.
3. Answer every error it can give with an `Outcome` (`->pipeError(...)`), `SomethingBroke`
   last. PHPStan names any error left.
4. List it in `src/Cli.php`.

## Checking it

```sh
vendor/bin/phpunit           # the tests
vendor/bin/phpstan analyse   # level max, with Turnout's extension: errors left, routes' parameters
vendor/bin/phpcs             # code style (PSR-12); vendor/bin/phpcbf fixes it
```

See Turnout's documentation, starting with "A project", for the kernel, the container, routes,
responses, tracing and console commands.
