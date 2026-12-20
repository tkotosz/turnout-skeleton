# A Turnout application

An application written as one pipeline, from the request to the response: its routes are tried in
turn, a route's steps do the work, and every error on the way is answered. PHPStan checks that no
error is left unanswered. Its console commands are pipelines too. The framework draws the
application and the commands, and replays the runs it kept.

## Running it

```sh
vendor/bin/turnout serve     # http://127.0.0.1:8000
curl -d name=ada http://127.0.0.1:8000/visits             # {"greeting":"Hello, ada! This is your 1st visit.","visit":1}
vendor/bin/turnout app:visit ada                          # Hello, ada! This is your 2nd visit.
vendor/bin/turnout app:visit ada --steps  # the same, the pipeline's steps shown as they run
curl http://127.0.0.1:8000/visits/ada                     # {"name":"ada","visits":2}: asking counts nothing
vendor/bin/turnout app:visits ada                         # ada has visited 2 times.
TURNOUT_EXAMPLES=1 vendor/bin/behat     # the tests, their runs kept as examples (var/examples/): see Example runs
vendor/bin/turnout view      # http://127.0.0.1:8070: the application drawn, the runs kept and the examples
vendor/bin/turnout view --editor vscode   # the same, a step's file opening in VS Code (or zed, phpstorm)
vendor/bin/turnout list      # the framework's tools and the application's console commands
```

`vendor/bin/turnout shell` (PsySH, `psy/psysh`, is required for development) opens a prompt on
the booted application, its services at hand: on its own container, `config/services.php` with
the development data; with `--services tests/services.php`, on the test container's definitions
laid over it (the in-memory adapters). `run(Visit::class, new Visitor('ada'))` runs a use case and
sums its run up.

Where it runs is `APP_ENV`: `.env` (committed) says `dev`; a machine's own settings go in
`.env.local` (not committed), and a server sets real environment variables, which always win.
With no `APP_ENV`, it is `prod`. The visits are counted in `VISITS_FILE` (`var/visits.json`).

In development every request's and command's run is kept in `var/traces`, 200 at most, with its
values (requests and responses as data), anything named like a secret (`password`, `token`,
`Authorization`, `Cookie`, …) kept as `***`. Elsewhere only the runs where something broke are
kept, without values. What breaks is also logged, a line on the error output. Both are set in
`config/services.php`.

For the monitoring (Grafana, Datadog, New Relic, …), the runs can be sent as OpenTelemetry spans
too, one for every run and each of its stages, with
[tkotosz/turnout-opentelemetry](https://github.com/tkotosz/turnout-opentelemetry):
`config/services.php` has the definition to uncomment, and the packages to require; the `OTEL_*`
variables say where the spans go.

## Where things go

The example greets a visitor and counts the visits: "Hello, ada! This is your 3rd visit."; and
tells how many times a name has visited, without counting. It is small, but laid out as an
application grows, in layers, each with one example of its tests: a value object, a use case that
changes something, one that only reads through a read model of its own.

```text
src/Domain/               the model, and the interfaces of what it needs
  VisitorName.php         a value object: from() gives a valid name or InvalidName (a domain error)
  Visits.php              where visits are counted (an interface)
  Greeting.php            a visitor greeted, with their visit's ordinal
src/Application/Visit/    a use case: a command in, a domain result or domain errors out; no HTTP, no console
  Visit.php               its pipeline: check the name, count the visit
  Data/ Component/        its command (Visitor), its steps
src/Application/VisitsOf/ a use case that only reads
  ReadModel/              what it reads through (VisitCounts) and what that gives (VisitCount)
src/Infrastructure/       adapters of the domain's interfaces and of the read models
  InMemoryVisits.php      for the application tests: counts, and reads the counts back
  FileVisits.php          a JSON file, what the application runs on: the same, from the file
src/Presentation/Http/    the way in over HTTP
  Api.php                 the application: its endpoints, then what is left answered (404, 500)
  Answer/                 answers several endpoints use (422 for a name)
  Visit/                  POST /visits: the request read into the command, the use case, the answers
  VisitsOf/               GET /visits/{name}
src/Presentation/Cli/     the way in on the command line
  Cli.php                 the console commands, listed
  Answer/                 answers several commands use
  Visit/                  app:visit <name>: its input, the use case, the Outcome
  VisitsOf/               app:visits <name>
features/                 the business rules of each use case, as scenarios
tests/                    the five kinds of tests (see Testing)
tests/services.php        the test container: what differs from config/services.php (the in-memory adapters)
config/services.php       how to build what the container can't: an interface's class, a class built from settings
public/index.php          the front controller: boots the project, answers the request (not edited)
.env                      where it runs (APP_ENV=dev), where visits are counted; .env.local for a machine's own
```

Dependencies point inward: the domain uses nothing of the others, the application only the
domain, the adapters only the domain, and the two ways in not each other. PHPStan checks it
(`tests/Architecture/Layers.php`, phpat): what each inner layer may use is listed, packages and
PHP's own classes included. It checks a use case's folders too (`UseCaseFolders.php`): a class in
`Error/` is a domain error, one in `Data/` is readonly.

The domain and the use cases are pure: the clock, chance, the environment and the outside world
come through a domain interface that an adapter implements. phpat sees classes, not functions, so
PHP's functions that read them (`time()`, `random_int()`, `getenv()`, `file_put_contents()`…) are
refused in `src/Domain/` and `src/Application/` by
[spaze/phpstan-disallowed-calls](https://github.com/spaze/phpstan-disallowed-calls), listed in
`phpstan.dist.neon`. It refuses PHP's superglobals in all of `src/` (the request and the
`Environment` come through the framework), and its "dangerous" set (`eval()`, `extract()`,
`var_dump()`…) everywhere.

PHP's functions that fail by returning `false` are called as their `Safe\` versions
([thecodingmachine/safe](https://github.com/thecodingmachine/safe)), which throw; PHPStan reports
one that isn't. An adapter turns Safe's exceptions into what its interface promises
(`FileVisits`: a `RuntimeException` naming the file). Where `false` is an answer rather than a
failure, PHP's own function stays, the reason said beside it (`CheckName`).

The container builds every class from its constructor: a parameter typed with a class or an
interface gets the container's entry for that type, and any other parameter its default value.
`config/services.php` defines the rest: an interface's class, and a class built from settings.
Every dependency is required: PHPStan reports a constructor parameter defaulting to a new object,
and a value object (one with `equals()`) compared with `===` instead of `equals()`
([tkotosz/phpstan-extra-rules](https://github.com/tkotosz/phpstan-extra-rules)).

## Testing

Five kinds, each proving one thing, each with its example:

| Kind | Proves | Where | Run with |
|---|---|---|---|
| Application | the use cases do what the business wants | `features/`, `tests/Application/` | `vendor/bin/behat` |
| Unit | a component does its job, every edge of it | `tests/Unit/` | `vendor/bin/phpunit` |
| Port | a way in turns its input into the command, and results and errors into answers | `tests/Ports/Http/`, `tests/Ports/Cli/` | `vendor/bin/phpunit` |
| Contract | every adapter of an interface behaves the same: the in-memory one and the real one | `tests/Contract/` | `vendor/bin/phpunit` |
| End to end | the booted application, its real container and configuration, holds together | `tests/EndToEnd/` | `vendor/bin/phpunit` |

- **The business rules are the features'**: scenarios in the business's words, no HTTP, no
  console, run through the use cases (one Behat suite, `application`) on the application's own
  container with the in-memory adapters swapped in (`tests/TestContainer.php`, made anew for each
  scenario, from `config/services.php` with `tests/services.php` laid over it: only what differs). One feature per use case, and one context per use case
  (`tests/Application/VisitContext.php`: the `When` that runs it, the `Then`s about its answer);
  steps more than one feature uses go in a shared context named after what it sets up
  (`VisitsContext`), and what the last use case gave goes in `LastResult`, so any context can check
  it. The contexts and their steps take the services they need, `LastResult` included, as typed
  parameters: Behat gives them from that container, the same object to every context of a
  scenario. `behat.php` lists every context. A scenario shows a rule through a few examples; the
  edges of the component behind it are its unit test's.
- **Each endpoint and command has a port test**: the way in run on requests or input objects,
  with a stand-in in place of its use case (`Turnout\Testing\StandIn`, through
  `Pipelines::with()`). It checks the translation only: the command the input became
  (`$standIn->received()`), and each answer, reached by what the stand-in gives. No data to set
  up, no rules run again; what the use case really gives is the features' to say.
- **Each interface the application tests fake has a contract test**: the same cases, through a
  data provider, for the in-memory adapter and the real one.
- **End to end, a few on purpose**: one request and one command through the booted kernel.

### Example runs

The application tests run every use case on chosen inputs and a known state. Kept, their runs are
examples: one for each example of a business rule, replayed in the viewer on the board of the use
case they ran, labeled with the scenario's title (`Visit › Each visit is counted`; a scenario
outline's row adds its values: `(name: "r2d2")`). They are kept on demand only, never in a plain
test run (CI included):

```sh
TURNOUT_EXAMPLES=1 vendor/bin/behat     # the example runs kept in var/examples/
vendor/bin/turnout runs --examples      # listed, one line each
vendor/bin/turnout view                 # replayed on the boards, apart from the runs that happened
```

In the viewer, "Try" puts a scenario together from the steps `features/` uses (or "Try from
here" on an example run), runs it with Behat on the test container, and replays its runs at once;
"Copy as scenario" gives it back to paste into a feature.

`TURNOUT_EXAMPLES` set to anything else than `1` names the folder to keep them in, relative to the
project unless absolute (`vendor/bin/turnout runs --traces <folder>` lists them). The test
container's `Traces` keeps them (`tests/services.php`): every run, with its values (test data
only). `ExampleContext`, a shared context with no steps, empties the folder before the suite, so
it holds the examples of the last run only, and writes each scenario's title in `CurrentExample`,
which the `Traces` reads as the runs' label.

The conventions above are checked too (`tests/Architecture/ConventionsTest.php`, run by PHPUnit):
every use case has its feature and its context, every context is listed in `behat.php`, every
endpoint is named in `Api` and every command in `Cli`, and each has its port test. Every
interface `tests/services.php` fakes has its adapters in a contract test. Every feature opens
with its rules (a `Rules:` line), and no feature uses a word of the ways in or the stores (HTTP,
status code, database: the list is in the test). The checks `.github/ci-ruleset.json` requires
are the jobs of `.github/workflows/ci.yml`. A failure names the file to add or the line to
write. A project that drops a convention deletes its test.

What each kind of test may use is checked by PHPStan (`tests/Architecture/TestKinds.php`, phpat).
The contexts may use only what is listed: the domain, the use cases, the pipeline's results,
Behat, `webmozart/assert` and the tests' own helpers. So no way in, no adapter, no PHPUnit and no
container lookup (only `ExampleContext`, whose hook runs before any scenario's container exists).
The port tests use no adapter, and no test or context extends another.

## Adding a use case

1. Write its scenarios first, in a new `features/<use_case>.feature`, its rules at the top, and
   the steps they need in a new `tests/Application/<UseCase>Context.php`, listed in `behat.php`.
   Its `When` runs the use case and keeps the result in `LastResult`. Steps another feature already
   has are reused; one a second feature needs moves to a shared context. A new interface's
   in-memory adapter goes in `tests/services.php`.
2. Write the use case in `src/Application/<UseCase>/`: its command in `Data/`, its steps in
   `Component/` (small classes taking a value and giving the next, or a domain error), its domain
   errors in `Error/`, and the pipeline. A value with a rule is a value object in the domain
   (`VisitorName::from()`), and the step that checks it parses it. A use case that only reads
   reads through a read model of its own in `ReadModel/` (an interface and the object it gives,
   made for what is shown), implemented from the same store; `tests/services.php` gives it
   the same in-memory store as the write side. What a step needs comes in through its constructor: an
   interface of the domain, its adapters in `src/Infrastructure/` (an in-memory one for the
   application tests, the real one in `config/services.php`, a contract test for both).
3. Give it a way in, with a port test: an endpoint, a command, or both.

## Adding an endpoint

1. Write it as a class in `src/Presentation/Http/<UseCase>/`. `__invoke()` returns its flow: the
   route (`Route::post('/visits')`), the request read into the use case's command
   (`MapRequest::to(...)`), the use case (`->pipe(Visit::class)`), the answer.
2. Answer every domain error it can give (`->pipeError(...)`), and the request's own
   (`UnprocessableInput`, `BadRequest`). PHPStan names any error left.
3. Name it in `src/Presentation/Http/Api.php`, in `choose`.
4. Its port test in `tests/Ports/Http/`.

## Adding a console command

1. Write its input class: the constructor's parameters are the arguments and options, marked
   `#[Argument]` or `#[Option]` (Symfony's attributes; `NoInput` when it takes none).
2. Write the command as a class marked `#[Command('group:name', 'what it does')]`. `__invoke()`
   returns its flow from the input class, read into the use case's command, the use case, ending
   with an `Outcome`: what to print, and the exit code.
3. Answer every error it can give with an `Outcome` (`->pipeError(...)`), `SomethingBroke`
   last. PHPStan names any error left.
4. List it in `src/Presentation/Cli/Cli.php`; its port test in `tests/Ports/Cli/`.

## Checking it

```sh
vendor/bin/behat             # the application tests: features/
vendor/bin/phpunit           # the unit, port, contract and end-to-end tests, and the conventions
vendor/bin/phpstan analyse   # level max: Turnout's extension (errors left, routes' parameters), the layers, strict rules, disallowed calls, extra rules
vendor/bin/phpcs             # code style (PSR-12, classes imported with use); vendor/bin/phpcbf fixes it
composer audit --locked      # the locked dependencies against the security advisories
infection --threads=max      # mutation testing: each small change to src/ caught by a PHPUnit test
```

Mutation testing needs [Infection](https://infection.github.io/) (its phar) and a coverage driver
(pcov or Xdebug). It changes `src/` in small ways, one at a time, and a PHPUnit test must catch each
change: 95% of the covered ones at least (`infection.json5`). Behat's scenarios are not run, so code
they alone cover counts as not covered. On a branch,
`infection --git-diff-lines --git-diff-base=origin/main --ignore-msi-with-no-mutations` mutates only
the lines it changes, as CI does for a pull request.

CI (`.github/workflows/ci.yml`) runs them all on every push and pull request, and daily
(mutation testing on a pull request's changed lines, on all the code on `main`): an
advisory published after `composer.lock` was written fails the audit (installing from the lock
resolves nothing, so Composer's own blocking of vulnerable versions doesn't apply). Commit
`composer.lock`: it is what runs in production.

See Turnout's documentation, starting with "A project", for the kernel, the container, routes,
responses, tracing and console commands; "Testing an application" explains the five kinds of
tests this skeleton has an example of.

## Dependency updates on GitHub

After the first push to `main`, let CI run. Check the job names in `.github/ci-ruleset.json`
against the results. From the new repository, run `bash .github/setup-dependabot.sh` with
`jq` and the GitHub CLI signed in as a repository administrator. This creates the default
branch ruleset if needed and verifies required checks, Dependabot alerts, automatic security
updates and auto-merge. If existing rules are missing checks, update them and run it again.

Dependabot checks Composer daily and GitHub Actions monthly. Security fixes are grouped
separately. The daily Composer audit can flag advisories before GitHub offers a fix.
Dependabot pull requests merge when required checks pass. A failed CI run mentions the
repository owner on the pull request.
