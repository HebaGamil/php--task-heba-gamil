<?php
class Circle
{
    private float $radius = 1.0;
    private string $color = "red";
    public function __construct(float $radius = 1.0, string $color = "red")
    {
        $this->radius = $radius;
        $this->color = $color;
    }
    public function getRadius(): float
    {
        return $this->radius;
    }
    public function getColor(): string
    {
        return $this->color;
    }
    public function setRadius(float $radius): void
    {
        $this->radius = $radius;
    }
    public function setColor(string $color): void
    {
        $this->color = $color;
    }
    public function getArea(): float
    {
        return pi() * $this->radius * $this->radius;
    }
    public function toString(): string
    {
        return "Circle[radius={$this->radius},color={$this->color}]";
    }
}
$circle1 = new Circle();

echo $circle1->toString();
echo "<br>";
echo "Radius: " . $circle1->getRadius();
echo "<br>";
echo "Color: " . $circle1->getColor();
echo "<br>";
echo "Area: " . $circle1->getArea();
echo "<br><br>";
$circle2 = new Circle(5);
echo $circle2->toString();
echo "<br>";
echo "Radius: " . $circle2->getRadius();
echo "<br>";
echo "Color: " . $circle2->getColor();
echo "<br>";
echo "Area: " . $circle2->getArea();
echo "<br><br>";
$circle3 = new Circle(7, "blue");
echo $circle3->toString();
echo "<br>";
echo "Radius: " . $circle3->getRadius();
echo "<br>";
echo "Color: " . $circle3->getColor();
echo "<br>";
echo "Area: " . $circle3->getArea();
echo "<br><br>";
$circle3->setRadius(10);
$circle3->setColor("green");

echo "After changing values:";
echo "<br>";

echo $circle3->toString();
echo "<br>";

echo "Area: " . $circle3->getArea();

?>