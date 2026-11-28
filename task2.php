<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');

interface Loggable
{
    public function log(string $message): void;
    public function getLogs(): array;
}

interface Storable
{
    public function save(): bool;
    public function load(int $id): mixed;
}

class Article implements Loggable, Storable
{
    private array $logs = [];

    public function __construct(private string $title, private string $text) {}

    public function log(string $message): void
    {
        $this->logs[] = date('Y-m-d H:i:s') . ' — ' . $message;
    }

    public function getLogs(): array
    {
        return $this->logs;
    }

    public function save(): bool
    {
        // имитация сохранения
        $this->log('Статья сохранена');
        return true;
    }

    public function load(int $id): mixed
    {
        // заглушка
        $this->log("Загружена статья #{$id}");
        return ['id' => $id, 'title' => 'Заглушка', 'text' => 'Текст-заглушка'];
    }

    public function getTitle(): string { return $this->title; }
}

// * Принимает любой объект, реализующий Storable
function process(Storable $item): void
{
    $result = $item->save();
    echo 'process(): save() вернул ' . var_export($result, true) . "<br>\n";
}

echo "<h2>Задание 2. Loggable + Storable</h2>";

$article = new Article('Интерфейсы в PHP', 'Текст статьи про интерфейсы...');
$article->log('Статья создана');

echo 'save(): ' . var_export($article->save(), true) . "<br>\n";
echo 'load(5): <pre>' . htmlspecialchars(print_r($article->load(5), true)) . '</pre>';

process($article);

echo '<h3>Логи</h3>';
foreach ($article->getLogs() as $line) {
    echo htmlspecialchars($line) . "<br>\n";
}

echo '<h3>Проверка интерфейсов</h3>';
var_dump($article instanceof Loggable, $article instanceof Storable);
