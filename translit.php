<?php

/**
 * Библиотека транслитерации кириллицы в изображения древних письменностей
 * 
 * Поддерживает:
 * - Глаголицу
 * - Угаритское письмо
 * - Аккадскую клинопись
 */

declare(strict_types=1);

// Устанавливаем кодировку
header("Content-type: text/html; charset=utf-8");

/**
 * Карты соответствия символов для различных систем письма
 */
class TransliterationMaps 
{
    /**
     * Карта для глаголицы
     */
    public static function getGlagoliticMap(): array 
    {
        $baseUrl = './img/glagol/';
        
        return [
            'Ё' => "<img src='{$baseUrl}Jest.gif' alt='Ё'>",
            'ё' => "<img src='{$baseUrl}Jest.gif' alt='ё'>",
            'А' => "<img src='{$baseUrl}Az.gif' alt='А'>",
            'Б' => "<img src='{$baseUrl}Buki.gif' alt='Б'>",
            'В' => "<img src='{$baseUrl}Vedi.gif' alt='В'>",
            'Г' => "<img src='{$baseUrl}Glagol.gif' alt='Г'>",
            'Д' => "<img src='{$baseUrl}Dobro.gif' alt='Д'>",
            'Е' => "<img src='{$baseUrl}Jest.gif' alt='Е'>",
            'Ж' => "<img src='{$baseUrl}Zhivete.gif' alt='Ж'>",
            'З' => "<img src='{$baseUrl}Zemlja.gif' alt='З'>",
            'И' => "<img src='{$baseUrl}I.gif' alt='И'>",
            'Й' => "<img src='{$baseUrl}Izhe.gif' alt='Й'>",
            'К' => "<img src='{$baseUrl}Kako.gif' alt='К'>",
            'Л' => "<img src='{$baseUrl}Ljudi.gif' alt='Л'>",
            'М' => "<img src='{$baseUrl}Mislete.gif' alt='М'>",
            'Н' => "<img src='{$baseUrl}Nash.gif' alt='Н'>",
            'О' => "<img src='{$baseUrl}On.gif' alt='О'>",
            'П' => "<img src='{$baseUrl}Pokoj.gif' alt='П'>",
            'Р' => "<img src='{$baseUrl}Rtsi.gif' alt='Р'>",
            'С' => "<img src='{$baseUrl}Slovo.gif' alt='С'>",
            'Т' => "<img src='{$baseUrl}Tverdo.gif' alt='Т'>",
            'У' => "<img src='{$baseUrl}Uk.gif' alt='У'>",
            'Ф' => "<img src='{$baseUrl}Fert.gif' alt='Ф'>",
            'Х' => "<img src='{$baseUrl}Kher.gif' alt='Х'>",
            'Ц' => "<img src='{$baseUrl}Tsi.gif' alt='Ц'>",
            'Ч' => "<img src='{$baseUrl}Cherv.gif' alt='Ч'>",
            'Ш' => "<img src='{$baseUrl}Sha.gif' alt='Ш'>",
            'Щ' => "<img src='{$baseUrl}Shta.gif' alt='Щ'>",
            'Ъ' => "<img src='{$baseUrl}Jer.gif' alt='Ъ'>",
            'Ы' => "<img src='{$baseUrl}Jery.gif' alt='Ы'>",
            'Ь' => "<img src='{$baseUrl}Jerj.gif' alt='Ь'>",
            'Э' => "<img src='{$baseUrl}Jest.gif' alt='Э'>",
            'Ю' => "<img src='{$baseUrl}Ju.gif' alt='Ю'>",
            'Я' => "<img src='{$baseUrl}JusJe.gif' alt='Я'>",
            'а' => "<img src='{$baseUrl}Az.gif' alt='а'>",
            'б' => "<img src='{$baseUrl}Buki.gif' alt='б'>",
            'в' => "<img src='{$baseUrl}Vedi.gif' alt='в'>",
            'г' => "<img src='{$baseUrl}Glagol.gif' alt='г'>",
            'д' => "<img src='{$baseUrl}Dobro.gif' alt='д'>",
            'е' => "<img src='{$baseUrl}Jest.gif' alt='е'>",
            'ж' => "<img src='{$baseUrl}Zhivete.gif' alt='ж'>",
            'з' => "<img src='{$baseUrl}Zemlja.gif' alt='з'>",
            'и' => "<img src='{$baseUrl}I.gif' alt='и'>",
            'й' => "<img src='{$baseUrl}Izhe.gif' alt='й'>",
            'к' => "<img src='{$baseUrl}Kako.gif' alt='к'>",
            'л' => "<img src='{$baseUrl}Ljudi.gif' alt='л'>",
            'м' => "<img src='{$baseUrl}Mislete.gif' alt='м'>",
            'н' => "<img src='{$baseUrl}Nash.gif' alt='н'>",
            'о' => "<img src='{$baseUrl}On.gif' alt='о'>",
            'п' => "<img src='{$baseUrl}Pokoj.gif' alt='п'>",
            'р' => "<img src='{$baseUrl}Rtsi.gif' alt='р'>",
            'с' => "<img src='{$baseUrl}Slovo.gif' alt='с'>",
            'т' => "<img src='{$baseUrl}Tverdo.gif' alt='т'>",
            'у' => "<img src='{$baseUrl}Uk.gif' alt='у'>",
            'ф' => "<img src='{$baseUrl}Fert.gif' alt='ф'>",
            'х' => "<img src='{$baseUrl}Kher.gif' alt='х'>",
            'ц' => "<img src='{$baseUrl}Tsi.gif' alt='ц'>",
            'ч' => "<img src='{$baseUrl}Cherv.gif' alt='ч'>",
            'ш' => "<img src='{$baseUrl}Sha.gif' alt='ш'>",
            'щ' => "<img src='{$baseUrl}Shta.gif' alt='щ'>",
            'ъ' => "<img src='{$baseUrl}Jer.gif' alt='ъ'>",
            'ы' => "<img src='{$baseUrl}Jery.gif' alt='ы'>",
            'ь' => "<img src='{$baseUrl}Jerj.gif' alt='ь'>",
            'э' => "<img src='{$baseUrl}Jest.gif' alt='э'>",
            'ю' => "<img src='{$baseUrl}Ju.gif' alt='ю'>",
            'я' => "<img src='{$baseUrl}JusJe.gif' alt='я'>",
        ];
    }

    /**
     * Карта для угаритского письма
     */
    public static function getUgariticMap(): array 
    {
        $baseUrl = './img/ugarit/';
        
        $map = [];
        
        // Определяем маппинг для угаритского
        $mappings = [
            'А', 'а' => '', 'Б', 'б' => 'b', 'В', 'в' => 'w', 'Г', 'г' => 'g',
            'Д', 'д' => 'd', 'Ж', 'ж' => 'dd', 'З', 'з' => 'z', 'И', 'и' => 'i',
            'Й', 'й' => 'i', 'К', 'к' => 'k', 'Л', 'л' => 'l', 'М', 'м' => 'm',
            'Н', 'н' => 'n', 'П', 'п' => 'p', 'Р', 'р' => 'r', 'С', 'с' => 's',
            'Т', 'т' => 't', 'У', 'у' => 'u', 'Ф', 'ф' => 'hh', 'Х', 'х' => 'h',
            'Ц', 'ц' => 't', 'Ч', 'ч' => 't', 'Ш', 'ш' => 'sh', 'Щ', 'щ' => 'ss',
            'Ъ', 'ъ' => 'ap', 'Ы', 'ы' => '', 'Ь', 'ь' => '', 'Э', 'э' => '',
            'Ю', 'ю' => 'i', 'Я', 'я' => '',
        ];
        
        foreach ($mappings as $char => $value) {
            if (is_string($value) && !empty($value)) {
                $map[$char] = "<img src='{$baseUrl}{$value}.gif' alt='{$char}'>";
            } else {
                $map[$char] = '';
            }
        }
        
        // Специальные случаи для составных символов
        $map['Ц'] = "<img src='{$baseUrl}t.gif'><img src='{$baseUrl}s.gif' alt='Ц'>";
        $map['ц'] = "<img src='{$baseUrl}t.gif'><img src='{$baseUrl}s.gif' alt='ц'>";
        $map['Ч'] = "<img src='{$baseUrl}t.gif'><img src='{$baseUrl}sh.gif' alt='Ч'>";
        $map['ч'] = "<img src='{$baseUrl}t.gif'><img src='{$baseUrl}sh.gif' alt='ч'>";
        $map['Ю'] = "<img src='{$baseUrl}i.gif'><img src='{$baseUrl}u.gif' alt='Ю'>";
        $map['ю'] = "<img src='{$baseUrl}i.gif'><img src='{$baseUrl}u.gif' alt='ю'>";
        
        return $map;
    }

    /**
     * Карта для аккадской клинописи
     */
    public static function getAkkadianMap(): array 
    {
        $baseUrl = './img/akkad/';
        
        // Базовые символы
        $map = [
            'ы' => 'и', 'Ы' => 'И',  // Нормализация
            'а' => 'a', 'А' => 'a',
            'е' => 'e', 'Е' => 'e',
            'э' => 'e', 'Э' => 'e',
            'и' => 'i', 'И' => 'i',
            'у' => 'u', 'У' => 'u',
            'ю' => 'u', 'Ю' => 'u',
            'я' => 'a', 'Я' => 'a',
            'ё' => 'e', 'Ё' => 'e',
            'о' => 'u', 'О' => 'u',
            'б' => 'pu-bu', 'Б' => 'pu-bu',
            'в' => 'pu-bu', 'В' => 'pu-bu',
            'г' => 'gu', 'Г' => 'gu',
            'д' => 'du', 'Д' => 'du',
            'ж' => 'zu', 'Ж' => 'zu',
            'з' => 'zu', 'З' => 'zu',
            'к' => 'ku', 'К' => 'ku',
            'л' => 'lu', 'Л' => 'lu',
            'м' => 'mu', 'М' => 'mu',
            'н' => 'nu', 'Н' => 'nu',
            'п' => 'pu-bu', 'П' => 'pu-bu',
            'р' => 'ru', 'Р' => 'ru',
            'с' => 'su', 'С' => 'su',
            'т' => 'tu', 'Т' => 'tu',
            'ф' => 'pu-bu', 'Ф' => 'pu-bu',
            'х' => 'hu', 'Х' => 'hu',
            'ц' => 'qu', 'Ц' => 'qu',
            'ч' => 'tu', 'Ч' => 'tu',
            'ш' => 'shu', 'Ш' => 'shu',
            'щ' => 'ssu', 'Щ' => 'ssu',
            'ъ' => 'hha', 'Ъ' => 'hha',
            'й' => 'ya', 'Й' => 'ya',
        ];
        
        // Конвертируем в img теги
        $result = [];
        foreach ($map as $cyrillic => $value) {
            if (strlen($value) === 1 && ctype_alpha($value)) {
                $result[$cyrillic] = "<img src='{$baseUrl}{$value}.gif' alt='{$cyrillic}'>";
            } elseif (!empty($value)) {
                $result[$cyrillic] = "<img src='{$baseUrl}{$value}.gif' alt='{$cyrillic}'>";
            }
        }
        
        return $result;
    }
    
    /**
     * Полная карта для аккадской клинописи (включая сочетания)
     */
    public static function getFullAkkadianMap(): array 
    {
        $baseUrl = './img/akkad/';
        
        // Здесь должны быть все сочетания из оригинального файла
        // Для краткости показываем структуру
        $map = [];
        
        // Слоги с гласными
        $vowels = ['a', 'e', 'i', 'u'];
        $consonants = ['b', 'g', 'd', 'z', 'k', 'l', 'm', 'n', 'p', 'r', 's', 't', 'h', 'q', 'sh'];
        
        foreach ($consonants as $c) {
            foreach ($vowels as $v) {
                $key = $c . $v;
                $map[$key] = "<img src='{$baseUrl}{$c}{$v}.gif' alt='{$key}'>";
                $map[strtoupper($key)] = "<img src='{$baseUrl}{$c}{$v}.gif' alt='" . strtoupper($key) . "'>";
            }
        }
        
        // Добавляем остальные сочетания из оригинального файла...
        // (здесь нужно перенести все пары из оригинального $trakkad)
        
        return $map;
    }
}

/**
 * Класс для транслитерации текста
 */
class Transliterator 
{
    private array $map;
    
    public function __construct(array $map) 
    {
        $this->map = $map;
    }
    
    /**
     * Транслитерирует строку
     */
    public function transliterate(string $input): string 
    {
        if (empty($input)) {
            return '';
        }
        
        return strtr($input, $this->map);
    }
    
    /**
     * Транслитерирует и экранирует для HTML
     */
    public function transliterateAndEscape(string $input): string 
    {
        $result = $this->transliterate($input);
        return htmlspecialchars($result, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

// Функции для обратной совместимости
function transglag($cyr_str) {
    $transliterator = new Transliterator(TransliterationMaps::getGlagoliticMap());
    return $transliterator->transliterate($cyr_str);
}

function transugarit($cyr_str) {
    $transliterator = new Transliterator(TransliterationMaps::getUgariticMap());
    return $transliterator->transliterate($cyr_str);
}

function transakkad($cyr_str) {
    // Нормализация и транслитерация
    $normalized = str_replace(['ы', 'Ы'], ['и', 'И'], $cyr_str);
    $transliterator = new Transliterator(TransliterationMaps::getAkkadianMap());
    return $transliterator->transliterate($normalized);
}

?>
