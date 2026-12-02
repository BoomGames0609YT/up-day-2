<?php
class Fraction {
    private $numerator;
    private $denominator;
    const DEFAULT_DENOMINATOR = 1;

    public function __construct($num, $den) {
        $this->numerator = $num;
        if ($den == 0) {
            echo "Предупреждение: знаменатель не может быть 0, заменён на " . self::DEFAULT_DENOMINATOR . "<br>";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $den;
        }
    }

    public function __toString() {
        return $this->numerator . "/" . $this->denominator;
    }

    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name) {
        switch ($name) {
            case "decimal":
                return $this->toDecimal();
            case "numerator":
                return $this->numerator;
            case "denominator":
                return $this->denominator;
            default:
                return "нет такого свойства";
        }
    }
}

$f1 = new Fraction(3, 4);
echo "Дробь: $f1<br>";
echo "Десятичное: " . $f1->decimal . "<br>";
echo "Числитель: " . $f1->numerator . "<br>";
echo "Знаменатель: " . $f1->denominator . "<br>";
echo "Несуществующее: " . $f1->foo . "<br><br>";

$f2 = new Fraction(10, 0);
echo "Дробь: $f2<br>";
echo "Десятичное: " . $f2->decimal . "<br>";
?>