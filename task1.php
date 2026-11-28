<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');

interface Shape
{
    public function area(): float;
    public function perimeter(): float;
}

class Rectangle implements Shape
{
    public function __construct(private float $a, private float $b) {}

    public function area(): float { return $this->a * $this->b; }
    public function perimeter(): float { return 2 * ($this->a + $this->b); }
}

class Circle implements Shape
{
    public function __construct(private float $radius) {}

    public function area(): float { return M_PI * $this->radius ** 2; }
    public function perimeter(): float { return 2 * M_PI * $this->radius; }
}

// Массив объектов разных классов — полиморфизм через интерфейс
$shapes = [
    new Rectangle(3, 4),
    new Circle(5),
    new Rectangle(10, 2.5),
    new Circle(1.5),
];

echo "<h2>Задание 1. Геометрические фигуры</h2>";
foreach ($shapes as $i => $shape) {
    printf(
        "%d. %s: площадь = %.2f, периметр = %.2f<br>\n",
        $i + 1,
        get_class($shape),
        $shape->area(),
        $shape->perimeter()
    );
}
