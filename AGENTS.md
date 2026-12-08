# A Turnout application

See `README.md` for how it is laid out, run and checked.

- The application is one pipeline (`src/Api.php`): routes in `Pipeline::choose(...)`, listed by
  hand, then the errors they give answered with `->pipeError(...)`. Nothing is found by scanning:
  a route answers requests only once `Api` lists it.
- A route, and a flow several routes share, has the application's shape: dependencies in the
  constructor, the flow in `pipeline()`, its `@return` naming the errors it can give.
- Steps are small classes with typed `__invoke()`. A domain error is a value returned, never an
  exception thrown.
- The container builds classes from their constructors. `config/services.php` defines only what
  it can't build: an interface's class, a class built from settings.
- Check every change with `vendor/bin/phpunit` and `vendor/bin/phpstan analyse` (level max).
