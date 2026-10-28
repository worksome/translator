# Translator

[![Latest Version on Packagist](https://img.shields.io/packagist/v/worksome/translator.svg?style=flat-square&label=Packagist)](https://packagist.org/packages/worksome/translator)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/worksome/translator/tests.yml?branch=main&label=Tests&style=flat-square)](https://github.com/worksome/translator/actions?query=workflow%3ATests)
[![GitHub PHPStan Action Status](https://img.shields.io/github/actions/workflow/status/worksome/translator/static.yml?branch=main&label=PHPStan&style=flat-square)](https://github.com/worksome/translator/actions?query=workflow%3APHPStan)
[![Total Downloads](https://img.shields.io/packagist/dt/worksome/translator.svg?style=flat-square&label=Downloads)](https://packagist.org/packages/worksome/translator)

A driver-based translation package for Laravel.

## Installation

You can install the package via composer:

```bash
composer require worksome/translator
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="translator-config"
```

## Configuration

The Google Cloud Translate driver uses the [Cloud Translation Advanced (v3) API](https://cloud.google.com/translate/docs/advanced/translating-text-v3).

```dotenv
# Falls back to GOOGLE_CLOUD_PROJECT when not set.
GOOGLE_CLOUD_TRANSLATE_PROJECT_ID=your-project-id

# Optional: path to a service account JSON key file (recommended).
GOOGLE_CLOUD_TRANSLATE_CREDENTIALS=/path/to/service-account.json

# Optional: an API key, used only when no credentials file is set.
GOOGLE_CLOUD_TRANSLATE_API_KEY=your-api-key
```

When neither is set, [Application Default Credentials](https://cloud.google.com/docs/authentication/application-default-credentials) are used. These are found, in order, from:

1. The `GOOGLE_APPLICATION_CREDENTIALS` environment variable, which points to a JSON credentials file (a service account key, or a workload or workforce identity federation configuration).
2. Your local credentials from `gcloud auth application-default login` (intended for development only).
3. The service account attached to the environment, when running on Google Cloud.

See [Authentication](https://github.com/googleapis/google-cloud-php/blob/main/AUTHENTICATION.md) in the Google Cloud PHP library for more details.

## Usage

```php
$translator = new \Worksome\Translator\TranslationManager();

$translator->driver('google_cloud_translate')->translate('Text to translate', 'en', 'da'); // TranslationDTO
$translator->driver('google_cloud_translate')->detectLanguage('Text to detect'); // DetectedLanguageDTO
```

### Via the Facade

```php
// Use the default driver
\Worksome\Translator\Facades\Translator::translate('');

// Use a custom driver
\Worksome\Translator\Facades\Translator::driver('google_cloud_translate')->translate('', 'en', 'da');
```

Test suites can utilise the [`null` driver](src/Drivers/NullDriver.php), this will always return the same string value as provided for translations.

## Testing

```bash
composer test
```

## Changelog

Please see [GitHub Releases](https://github.com/worksome/translator/releases) for more information on what has changed recently.

## Credits

- [Owen Voke](https://github.com/owenvoke)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
