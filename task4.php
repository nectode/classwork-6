<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/classes/Loggable.php'; // трейт Loggable из задания 3

// ---------- Часть А: конфликт трейтов ----------
trait JsonExporter
{
    public function describe(): string
    {
        return json_encode(get_object_vars($this), JSON_UNESCAPED_UNICODE);
    }
}

trait XmlExporter
{
    public function describe(): string
    {
        $xml = '<report>';
        foreach (get_object_vars($this) as $key => $value) {
            $xml .= "<{$key}>" . htmlspecialchars((string)$value) . "</{$key}>";
        }
        return $xml . '</report>';
    }
}

class Report
{
    use JsonExporter, XmlExporter {
        JsonExporter::describe insteadof XmlExporter;
        XmlExporter::describe as describeAsXml;
    }

    public function __construct(public string $title, public int $pages) {}
}

echo "<h2>Задание 4. Конфликт и композиция трейтов</h2>";
echo "<h3>Часть А</h3>";
$report = new Report('Годовой отчёт', 42);
echo 'describe() (JSON): ' . htmlspecialchars($report->describe()) . "<br>\n";
echo 'describeAsXml() (XML): ' . htmlspecialchars($report->describeAsXml()) . "<br>\n";

// ---------- Часть Б: трейт использует другой трейт ----------
trait CrudOperations
{
    use Loggable; // композиция: трейт внутри трейта

    // абстрактный метод в трейте — класс обязан его реализовать
    abstract protected function getTable(): string;

    public function create(array $data): void
    {
        $this->log("INSERT INTO {$this->getTable()}: " . json_encode($data, JSON_UNESCAPED_UNICODE));
    }

    public function read(int $id): void
    {
        $this->log("SELECT FROM {$this->getTable()} WHERE id = {$id}");
    }

    public function delete(int $id): void
    {
        $this->log("DELETE FROM {$this->getTable()} WHERE id = {$id}");
    }
}

class Product
{
    use CrudOperations;

    protected function getTable(): string
    {
        return 'products';
    }
}

echo "<h3>Часть Б</h3>";
$product = new Product();
$product->create(['name' => 'Мышь', 'price' => 990]); // метод CrudOperations
$product->read(1);                                    // метод CrudOperations
$product->delete(1);                                  // метод CrudOperations
$product->log('Ручная запись в лог');                 // метод Loggable (через CrudOperations)
$product->printLogs();                                // метод Loggable
