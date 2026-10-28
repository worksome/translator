<?php

declare(strict_types=1);

namespace Worksome\Translator;

use Illuminate\Support\Manager;
use Worksome\Translator\Contracts\Factory;
use Worksome\Translator\Contracts\Translator;
use Worksome\Translator\Drivers\GoogleCloudTranslateDriver;
use Worksome\Translator\Drivers\NullDriver;

/** @mixin Translator */
class TranslationManager extends Manager implements Factory
{
    public function createGoogleCloudTranslateDriver(): GoogleCloudTranslateDriver
    {
        return new GoogleCloudTranslateDriver(
            $this->nullableString('translator.google_cloud_translate.project_id'),
            $this->nullableString('translator.google_cloud_translate.key'),
            $this->nullableString('translator.google_cloud_translate.credentials')
        );
    }

    public function createNullDriver(): NullDriver
    {
        return new NullDriver();
    }

    public function getDefaultDriver(): string
    {
        return $this->nullableString('translator.driver') ?? 'null';
    }

    private function nullableString(string $key): string|null
    {
        $value = $this->config->get($key);

        return is_string($value) ? $value : null;
    }
}
