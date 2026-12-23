# Sluggable

A single Eloquent trait that generates unique model slugs.

## Commands

- `composer test`: run the tests
- `composer code-standards`: run Pint and PHPStan (level 10)
- `vendor/bin/phpunit --filter=name`: run one test

## PHP

- `declare(strict_types=1)` on every PHP file
- Type all parameters and declare all return types
- Closures are typed, with return types, and `static` where they do not use `$this`
- `protected` over `private`; no `final`
- No `else`; return early
- Methods are 20 lines or fewer
- Descriptive variable names
- Strict emptiness checks (`=== []`, `=== ''`); never `empty()`
- PHPDoc blocks over inline comments, with array shapes and `@throws`
- No comments unless the code is complex enough to warrant them
- Order methods public first, then protected

## Package

- `src/traits` is lower case on purpose and matches the autoload map. Never rename it or either namespace, even though traits in the apps live in `Concerns/`
- Public and protected members, and the `$slugField`, `$slugFields` and `$invalidSlugs` properties, are the public API. Changing them is a breaking change
- No application layers
- PHPStan sees the trait only through `tests/Models`, so add a model there when the trait gains a new configuration

## Testing

- Mark tests with `#[Test]` and name them in snake_case without a `test_` prefix
- Assert outcomes, not implementation; no reflection
- No comments in tests
- Tests run against in-memory SQLite through Testbench

## Git

- Work on `main`
- Show the whole diff, then make one commit and push
- The commit is a conventional subject line only, `type: lower-case imperative summary`, with type `feat`, `fix`, `docs`, `test`, `refactor` or `chore`
- No body, no `Co-Authored-By` and no session trailers
- A release is a version tag, made only after asking
