# Rector Extras

Additional [Rector](https://getrector.com) rules for Laravel to roll it the FSAC way.

> ⚠️ This package has not yet reached v1 and may introduce breaking changes between releases. Pin to a specific version.

## Installation

As an internal tool this package is not currently available on Packagist. To install it, add a `vcs` repository entry to your project's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://gitlab.com/fullstackappco/rector-extras"
        }
    ]
}
```

Then require the package:

```bash
composer require --dev fsac/rector-extras "0.1.4"
```

## Usage

Register rules in your `rector.php`:

```php
use FullStackAppCo\RectorExtras\Rules\ArtisanExitCodeAssertionRector;
use FullStackAppCo\RectorExtras\Rules\HelperFunctionToFacadeRector;
use FullStackAppCo\RectorExtras\Rules\HttpStatusAssertionRector;
use FullStackAppCo\RectorExtras\Rules\NativeStringFunctionToStrRector;
use FullStackAppCo\RectorExtras\Rules\TestPrefixToAttributeRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([
        ArtisanExitCodeAssertionRector::class,
        HelperFunctionToFacadeRector::class,
        HttpStatusAssertionRector::class,
        NativeStringFunctionToStrRector::class,
        TestPrefixToAttributeRector::class,
    ]);
```

## Rules

- `ArtisanExitCodeAssertionRector` — converts Artisan test assertions on the generic exit code to the explicit assertion, e.g. `$this->artisan('list')->assertExitCode(0)` becomes `$this->artisan('list')->assertSuccessful()` and `assertExitCode(1)` becomes `assertFailed()`.
- `HelperFunctionToFacadeRector` — converts Laravel's global helper functions to their equivalent static calls, e.g. `config('app.name')` becomes `Config::get('app.name')`, `collect($items)` becomes `Collection::make($items)` and `now()` becomes `Carbon::now()`.
- `HttpStatusAssertionRector` — converts HTTP test assertions on the generic status code to the explicit assertion, e.g. `$this->get('/')->assertStatus(200)` becomes `$this->get('/')->assertOk()` and `assertStatus(403)` becomes `assertForbidden()`. Only status codes with an exactly equivalent assertion are converted, so `204` (`assertNoContent()` also asserts an empty body) is left alone.
- `NativeStringFunctionToStrRector` — converts native PHP string functions to their equivalent `Str` helper methods, e.g. `str_replace($a, $b, $c)` becomes `Str::replace($a, $b, $c)` and `strtolower($s)` becomes `Str::lower($s)`. Only functions whose `Str` counterpart takes the same arguments in the same order are converted; note the `Str` helpers are multibyte-aware where the native functions are not.
- `TestPrefixToAttributeRector` — converts PHPUnit test methods named with the `test` prefix to the `#[Test]` attribute, e.g. `test_it_works()` becomes `#[Test] it_works()` and `testItWorks()` becomes `#[Test] itWorks()`. `#[Depends]` attributes in the same class are updated to match. Methods whose unprefixed name is already taken, or that don't read as `test_…`/`testX…` (e.g. `testable()`), are left alone.

## License

[MIT](LICENSE.md)
