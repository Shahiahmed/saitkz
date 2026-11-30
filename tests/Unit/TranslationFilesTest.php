<?php

namespace Tests\Unit;

use App\Enums\Locale;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Во всех языковых файлах lang/{kk,ru,en,zh}/site.php должен быть один и
 * тот же набор ключей. Иначе на сайте вместо текста всплывёт «site.hero.title»
 * или, хуже, шаблон упадёт на @foreach по строке.
 */
class TranslationFilesTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function translatedLocales(): array
    {
        $locales = [];

        foreach (Locale::cases() as $locale) {
            if ($locale !== Locale::Default) {
                $locales[$locale->value] = [$locale->value];
            }
        }

        return $locales;
    }

    #[DataProvider('translatedLocales')]
    public function test_language_file_has_the_same_keys_as_kazakh(string $locale): void
    {
        $default = $this->keys(require dirname(__DIR__, 2).'/lang/'.Locale::Default->value.'/site.php');
        $translated = $this->keys(require dirname(__DIR__, 2).'/lang/'.$locale.'/site.php');

        $this->assertSame([], array_values(array_diff($default, $translated)), "В lang/{$locale}/site.php не хватает ключей.");
        $this->assertSame([], array_values(array_diff($translated, $default)), "В lang/{$locale}/site.php лишние ключи.");
    }

    /**
     * Ключи в точечной нотации. Списки (hero.points, process.steps…) берём
     * целиком — их длина на разных языках может отличаться.
     *
     * @param  array<array-key, mixed>  $values
     * @return list<string>
     */
    private function keys(array $values, string $prefix = ''): array
    {
        $keys = [];

        foreach ($values as $key => $value) {
            $path = $prefix.$key;

            if (is_array($value) && ! array_is_list($value)) {
                array_push($keys, ...$this->keys($value, $path.'.'));
            } else {
                $keys[] = $path;
            }
        }

        return $keys;
    }
}
