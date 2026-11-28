<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/classes/Loggable.php'; // трейт Loggable

trait Timestampable
{
    private ?DateTime $createdAt = null;

    public function setCreatedAt(): void
    {
        $this->createdAt = new DateTime();
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt ? $this->createdAt->format('Y-m-d H:i:s') : 'не задано';
    }
}

class Order
{
    use Loggable, Timestampable;

    public function __construct(private string $item)
    {
        $this->setCreatedAt();
        $this->log("Создан заказ: {$item}");
    }

    public function pay(): void
    {
        $this->log("Заказ «{$this->item}» оплачен");
    }
}

class User
{
    use Loggable;

    public function __construct(private string $name)
    {
        $this->log("Зарегистрирован пользователь: {$name}");
    }

    public function login(): void
    {
        $this->log("Пользователь {$this->name} вошёл в систему");
    }
}

echo "<h2>Задание 3. Трейты Loggable и Timestampable</h2>";

$order = new Order('Ноутбук');
$order->pay();
echo '<h3>Order</h3>';
echo 'Создан: ' . $order->getCreatedAt() . "<br>\n";
$order->printLogs();

$user = new User('Иван');
$user->login();
echo '<h3>User</h3>';
$user->printLogs();
echo 'У User есть getCreatedAt()? ' . var_export(method_exists($user, 'getCreatedAt'), true);
