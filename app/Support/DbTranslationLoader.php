<?php

namespace App\Support;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Translation\FileLoader;

class DbTranslationLoader extends FileLoader
{
    /**
     * Build a DB-aware loader preserving the original loader's paths
     * (project lang + framework vendor lang).
     */
    public static function wrap(FileLoader $loader): self
    {
        $self = new self($loader->files, $loader->paths);

        foreach ($loader->jsonPaths as $path) {
            $self->addJsonPath($path);
        }

        return $self;
    }

    /**
     * Load the messages for the given locale. DB overrides (admin Texts)
     * take precedence over the bundled lang JSON files.
     */
    public function load($locale, $group, $namespace = null)
    {
        $lines = parent::load($locale, $group, $namespace);

        if ($group === '*' && ($namespace === null || $namespace === '*')) {
            $lines = $this->applyOverrides($lines, $locale);
        }

        return $lines;
    }

    protected function applyOverrides(array $lines, string $locale): array
    {
        static $overrides = null;

        if ($overrides === null) {
            $overrides = [];
            try {
                $rows = \App\Models\SiteText::query()
                    ->whereNotNull('value_ar')
                    ->orWhereNotNull('value_en')
                    ->get(['key', 'value_ar', 'value_en']);
                foreach ($rows as $row) {
                    $overrides[$row->key] = $row;
                }
            } catch (\Throwable $e) {
                return $lines;
            }
        }

        foreach ($overrides as $key => $row) {
            $value = $locale === 'en' ? $row->value_en : $row->value_ar;

            if (is_string($value) && $value !== '') {
                $lines[$key] = $value;
            }
        }

        return $lines;
    }
}