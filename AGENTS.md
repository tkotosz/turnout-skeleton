# A Turnout application

See `README.md` for how it is laid out, run and checked.

- Layers: `src/Domain/` (the model, the interfaces of what it needs), `src/Application/<UseCase>/`
  (a use case: a command in, a domain result or domain errors out; `Data/`, `Component/`,
  `Error/`, and `ReadModel/` for one that only reads), `src/Infrastructure/` (adapters of the
  domain's interfaces and of the read models, listed in the adapters' phpat rule), and the ways in,
  `src/Presentation/Http/` and `src/Presentation/Cli/`. Dependencies point inward, checked by
  PHPStan (`tests/Architecture/Layers.php`, phpat): what the inner layers may use is listed;
  a package or PHP class a layer needs is added there, on purpose.
- The application over HTTP is one pipeline (`src/Presentation/Http/Api.php`): endpoints named in
  `Pipeline::choose(...)` by class, listed by hand, then what is left answered. Nothing is found
  by scanning: an endpoint answers requests only once `Api` names it. Console commands are listed
  by hand in `src/Presentation/Cli/Cli.php`.
- An endpoint, a use case, a command, and a flow several share, is a class making its pipeline:
  the flow returned by `__invoke()`, its `@return` naming the errors it can give, its steps named
  by class (`->pipe(CountVisit::class)`). The kernel has the container make every class named; a
  class's dependencies go in its own constructor, never passed along.
- A console command is marked `#[Command('group:name', …)]`: from its input class (constructor
  parameters marked `#[Argument]` / `#[Option]`) to an `Outcome`, every error answered
  (`SomethingBroke` last).
- Steps are small classes with typed `__invoke()`. A domain error is a value returned, never an
  exception thrown.
- The domain and the use cases are pure: the clock, chance, the environment and the outside world
  come through a domain interface an adapter implements. PHPStan refuses PHP's functions that
  read them there, and superglobals in all of `src/` (spaze/phpstan-disallowed-calls, the list in
  `phpstan.dist.neon`; a function a layer may call comes off the list on purpose).
- A value with a rule is a value object (`VisitorName`: a private constructor, `from()` giving the
  value or a domain error, `asString()`, `equals()`); what holds one holds a valid one. Every
  dependency is required: no optional constructor argument with a default object. PHPStan checks
  both halves it can (tkotosz/phpstan-extra-rules): an object with `equals()` compared with `===`
  or `!==`, and a constructor parameter defaulting to `new …`, are reported.
- PHP's functions that fail by returning `false` are called as their `Safe\` versions
  (`use function Safe\fopen;`); PHPStan reports one that isn't. An adapter catches Safe's
  exceptions and throws what its interface promises. Where `false` is an answer, PHP's own
  function stays, the rule silenced on that line with the reason.
- The container builds classes from their constructors. `config/services.php` defines only what
  it can't build: an interface's class, a class built from settings.
- Tests, five kinds, one example of each to copy (README "Testing"):
  - business rules only as scenarios in `features/` (Behat, the `application` suite: the use
    cases on the application's container with the in-memory adapters, `tests/TestContainer.php`
    booting it with `tests/services.php`: only what differs from `config/services.php`),
    in the business's words; one feature and one context per use case (`tests/Application/`),
    shared contexts for steps more than one feature uses, the last use case's result in
    `LastResult`, every context listed in `behat.php`; no base contexts; contexts take services as
    typed step or constructor parameters (Behat autowires them; no container lookups in steps),
    check with `webmozart/assert`; `ExampleContext` (hooks only) labels the example runs
    `TURNOUT_EXAMPLES=1 vendor/bin/behat` keeps in `var/examples/` (README "Example runs");
  - unit tests (`tests/Unit/`) for a component's edges;
  - a port test for each endpoint and command (`tests/Ports/`): the translation only, the use
    case replaced by a stand-in (`StandIn::giving(...)`, `Pipelines::with([UseCase::class => ...])`):
    the command it received, and each result and error answered;
  - a contract test for each interface the application tests fake (`tests/Contract/`): the same
    cases for the in-memory and the real adapter, through a data provider;
  - end to end (`tests/EndToEnd/`): a few, through the booted kernel.
  A behavior is tested at one level only. The conventions are tested too
  (`tests/Architecture/ConventionsTest.php`, PHPUnit): every use case has its feature and its
  context, every context is listed in `behat.php`, every endpoint is named in `Api` and every
  command in `Cli`, and each has its port test; every interface `tests/services.php` fakes has
  its adapters in a contract test; every feature opens with `Rules:` and uses no word of the ways
  in or the stores; the ruleset's required checks are the CI jobs. A failure names the file to
  add or the line to write. A project that drops a convention deletes its test. PHPStan checks what each kind of
  test may use (`tests/Architecture/TestKinds.php`: the contexts an allowlist, no adapter in a
  port test, no base test or context) and a use case's folders (`UseCaseFolders.php`: `Error/`
  holds domain errors, `Data/` readonly classes).
- `composer.lock` is committed. CI (`.github/workflows/ci.yml`) installs from it and audits it
  (`composer audit --locked`), daily too.
- Check every change with `vendor/bin/behat --strict`, `vendor/bin/phpunit`,
  `vendor/bin/phpstan analyse` (level max, strict rules, the layers, disallowed calls, extra rules) and `vendor/bin/phpcs`
  (PSR-12, and classes imported with `use`, root-namespace ones too: `use RuntimeException;`, never
  `\RuntimeException`; `vendor/bin/phpcbf` fixes what it reports, long lines are wrapped by hand).
- Mutation testing: `infection --threads=max` (with pcov or Xdebug), 95% of covered mutants caught
  (`infection.json5`); CI runs it on a pull request's changed lines (`--git-diff-lines
  --git-diff-base=origin/main --ignore-msi-with-no-mutations`) and on all the code on `main`. An
  escaped mutant is a test missing, or a change nothing can see: then the mutator is left out for
  that code in `infection.json5`, the reason beside it.

## Finding your way

Read the application's shape and its runs as text before opening files:

- `vendor/bin/turnout map`: every route and console command, one block each: its stages with
  their file and line, a use case's steps inline in brackets (shown once; by name where used
  again), the errors each stage gives, what answers them, and `⚡` on a stage that may throw.
  `turnout map <text>` shows only the routes and commands whose name, path or class holds the
  text; `--no-files` leaves the files out.
- `vendor/bin/turnout runs`: the runs kept in `var/traces/`, newest first, one line each: when,
  the label, the outcome (a value, which error, or broken) and the stage that broke. `--failed`
  shows the failed runs only; `--examples` the example runs the tests kept in `var/examples/`
  (`TURNOUT_EXAMPLES=1 vendor/bin/behat` keeps them): how each use case carries each scenario
  through, labeled with the scenario's title.
- `vendor/bin/turnout run <id>`: one run, stage by stage, nested stages indented, each with its
  rail and its time, its values when the run kept them (long ones cut, `--full` for all), and
  where a stage threw, the exception with its file and line.
- `runs` and `run` take `--traces <folder>` for runs copied from elsewhere (a server's, a CI
  run's).
- `vendor/bin/turnout view`: the same on boards, in the browser, for a person to look at; the
  example runs apart from the runs that happened.

## Pitfalls

Each with what to do instead. Add one when you find it; one fixed in Turnout leaves the list.

- PHPStan reads no `@param` PHPDoc on an arrow function, so a handler typed there loses what the
  PHPDoc said (`Invalid<InvalidName>` read as `Invalid`). A handler taking `Invalid<X>`, or
  anything only PHPDoc can say, is a class with a typed `__invoke()`, or a named function.
- `Pipeline::validateAll()` gives each part's value with its type widened: a part giving a
  `non-empty-string` arrives as `string`. The step after it takes the wider type, and checks the
  value again where the narrower one matters (a value object's `from()`).
- PHPStan's result cache, kept from another PHP version, hides errors. After switching PHP
  versions, run `vendor/bin/phpstan clear-result-cache` before `vendor/bin/phpstan analyse`.

## GitHub setup

Keep the Dependabot configuration and both Dependabot workflows. After the first push to
`main`, run `bash .github/setup-dependabot.sh` as a repository administrator. `ConventionsTest`
checks that `.github/ci-ruleset.json` requires exactly the CI jobs; when the jobs change, change
the ruleset on GitHub too. Verify that the first Dependabot pull request has auto-merge enabled
and waits for required checks.
