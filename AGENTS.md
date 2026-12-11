# A Turnout application

See `README.md` for how it is laid out, run and checked.

- The application is one pipeline (`src/Api.php`): routes named in `Pipeline::choose(...)` by
  class, listed by hand, then the errors they give answered with `->pipeError(...)`. Nothing is
  found by scanning: a route answers requests only once `Api` names it.
- A route, and a flow several routes share, is a class making its pipeline: the flow returned by
  `__invoke()`, its `@return` naming the errors it can give, its steps named by class
  (`->pipe(SaveUser::class)`). The kernel has the container make every class named, when the
  application is built; a class's dependencies go in its own constructor, never passed along. A
  shared flow is named where it goes: `->pipeError(AnswerConflict::class)`.
- A console command is a class making its pipeline too, marked `#[Command('group:name', …)]`:
  from its input class (constructor parameters marked `#[Argument]` / `#[Option]`) to an
  `Outcome`, every error answered (`SomethingBroke` last), listed by hand in `src/Cli.php`.
- Steps are small classes with typed `__invoke()`. A domain error is a value returned, never an
  exception thrown.
- The container builds classes from their constructors. `config/services.php` defines only what
  it can't build: an interface's class, a class built from settings.
- Check every change with `vendor/bin/phpunit`, `vendor/bin/phpstan analyse` (level max) and
  `vendor/bin/phpcs` (PSR-12; `vendor/bin/phpcbf` fixes what it reports, long lines are wrapped by
  hand).
