<?php

/**
 * Мастер клинописи
 * Преобразование имен в аккадскую клинопись
 */

declare(strict_types=1);

// Конфигурация
define('SITE_NAME', 'Мастер клинописи');
define('PAGE_TITLE', 'Трансклинирование имени в аккадской графике');
define('BASE_PATH', dirname(__DIR__));

// Устанавливаем кодировку и заголовки
header("Content-Type: text/html; charset=utf-8");
header("X-Content-Type-Options: nosniff");

// Подключаем необходимые файлы
require_once __DIR__ . '/translit.php';

// Функция для безопасного экранирования вывода
function escape(string $string): string 
{
    return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// Функция для генерации кода для вставки
function generateEmbedCode(string $name, string $imageHtml): array 
{
    $escapedName = escape($name);
    $escapedImageHtml = htmlspecialchars($imageHtml, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    
    $url = 'http://nevmenandr.net/pages/akkad.php';
    $linkText = "Имя {$escapedName} в аккадской клинописи";
    
    // Генерируем текстовое представление
    $textRepresentation = strip_tags($imageHtml);
    $textRepresentation = preg_replace('/[^a-zA-Z-]/', '', $textRepresentation);
    
    return [
        'link' => "<a href=\"{$url}\" title=\"{$linkText}\">{$escapedImageHtml}</a>",
        'text' => $textRepresentation,
        'full' => "{$linkText}: [{$textRepresentation}]\n{$url}"
    ];
}

// Подключаем шаблон страницы
include(BASE_PATH . "/t/tb.php");

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Преобразование имен и слов в аккадскую клинопись">
    <title><?= escape(PAGE_TITLE) ?> - <?= escape(SITE_NAME) ?></title>
    
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #34495e;
            --border-color: #ddd;
            --code-bg: #f8f9fa;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: var(--primary-color);
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
        }
        
        h1 {
            color: var(--secondary-color);
            border-bottom: 3px solid var(--border-color);
            padding-bottom: 10px;
        }
        
        .alert {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 12px 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        
        form {
            margin: 20px 0;
        }
        
        input[type="text"] {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            border: 2px solid var(--border-color);
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        
        input[type="submit"] {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        
        input[type="submit"]:hover {
            background: var(--secondary-color);
        }
        
        .panel {
            margin: 30px 0;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .panel-heading {
            background: #f5f5f5;
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
            font-weight: bold;
        }
        
        .panel-body {
            padding: 20px;
            text-align: center;
        }
        
        .code {
            background: var(--code-bg);
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 10px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            overflow-x: auto;
            margin: 10px 0;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
            text-align: center;
            font-size: 14px;
            color: #666;
        }
        
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .code {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1><?= escape(PAGE_TITLE) ?></h1>
    
    <div class="alert">
        ⚠️ <strong>Внимание:</strong> Транслитерируются только кириллические буквы. 
        Все остальные графические символы остаются в неизменном начертании.
    </div>
    
    <form method="POST" action="">
        <input type="text" 
               name="akkname" 
               placeholder="Введите имя или текст на русском языке..."
               value="<?= isset($_POST['akkname']) ? escape($_POST['akkname']) : '' ?>"
               autofocus>
        <input type="submit" name="submit" value="Перекодировать">
    </form>
    
    <?php if (!empty($_POST['akkname'])): 
        $originalText = $_POST['akkname'];
        
        // Нормализуем текст (замена ы на и)
        $normalizedText = str_replace(['ы', 'Ы'], ['и', 'И'], $originalText);
        
        // Транслитерируем
        $transliterated = transakkad($normalizedText);
        
        // Генерируем код для вставки
        $embedCode = generateEmbedCode($originalText, $transliterated);
    ?>
    
    <div class="panel">
        <div class="panel-heading">
            Имя <strong><?= escape($originalText) ?></strong> в аккадской клинописи:
        </div>
        <div class="panel-body">
            <?= $transliterated ?>
        </div>
    </div>
    
    <div class="panel">
        <div class="panel-heading">
            Код для вставки в блог / на сайт
        </div>
        <div class="panel-body" style="text-align: left;">
            <div class="code">
                <?= $embedCode['link'] ?>
            </div>
            
            <div class="code">
                Текстовое представление: <?= escape($embedCode['text']) ?>
            </div>
            
            <div class="code">
                &lt;a href="http://nevmenandr.net/pages/akkad.php" 
                   title="Имя &lt;?= escape($originalText) ?&gt; в аккадской клинописи"&gt;
                   &lt;?= escape($transliterated) ?&gt;
                &lt;/a&gt;
            </div>
            
            <div class="code">
                [<?= escape($embedCode['text']) ?>]
            </div>
            
            <div class="code" style="font-size: 12px;">
                &lt;font size="-2"&gt;
                    Мастер клинописи. Идея — 
                    &lt;a href='http://alchutoff.livejournal.com/profile'&gt;
                        &lt;img src='http://stat.livejournal.com/img/userinfo.gif' 
                             alt='[info]' width='10' height='10' 
                             style='vertical-align: bottom; border: 0; padding-right: 1px;' /&gt;
                    &lt;/a&gt;
                    &lt;a href='http://alchutoff.livejournal.com/'&gt;
                        &lt;b&gt;alchutoff&lt;/b&gt;
                    &lt;/a&gt;
                    &lt;a href="http://nevmenandr.net/pages/akkad.php"&gt;
                        (увидеть своё имя в аккадской графике)
                    &lt;/a&gt;
                &lt;/font&gt;
            </div>
        </div>
    </div>
    
    <?php endif; ?>
    
    <div class="footer">
        <p>© <?= date('Y') ?> <?= escape(SITE_NAME) ?> — Преобразование текста в древние системы письма</p>
    </div>
</div>

<?php 
// Подключаем футер если необходимо
if (isset($footer2)) {
    echo $footer2;
}
?>

</body>
</html>
