<?php
class Rectangle
{
    private float $length = 1.0;
    private float $width = 1.0;
    public function __construct(
        float $length = 1.0,
        float $width = 1.0
    ) {
        $this->length = $length;
        $this->width = $width;
    }
    public function getLength(): float
    {
        return $this->length;
    }
    public function setLength(float $length): void
    {
        $this->length = $length;
    }

    public function getWidth(): float
    {
        return $this->width;
    }

    public function setWidth(float $width): void
    {
        $this->width = $width;
    }

    public function getArea(): float
    {
        return $this->length * $this->width;
    }

    public function getPerimeter(): float
    {
        return 2 * ($this->length + $this->width);
    }

    public function toString(): string
    {
        return "Rectangle[length={$this->length},width={$this->width}]";
    }
}
$rectangle1 = new Rectangle();

echo $rectangle1->toString();
echo "<br>";

echo "Area = " . $rectangle1->getArea();
echo "<br>";
echo "Perimeter = " . $rectangle1->getPerimeter();
echo "<br><br>";
$rectangle2 = new Rectangle(10, 5);

echo $rectangle2->toString();
echo "<br>";

echo "Length = " . $rectangle2->getLength();
echo "<br>";
echo "Width = " . $rectangle2->getWidth();
echo "<br>";

echo "Area = " . $rectangle2->getArea();
echo "<br>";
echo "Perimeter = " . $rectangle2->getPerimeter();

?>