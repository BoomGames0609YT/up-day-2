<?php
class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo() {
        echo "{$this->title} — {$this->price} руб.<br>";
    }

    public function priceWithDiscount($percent) {
        return $this->price - $this->price * $percent / 100;
    }
}

class Cart {
    private $items = [];
    public static $totalCarts = 0;

    public function __construct() {
        self::$totalCarts++;
    }

    public function addProduct(Product $p) {
        $this->items[] = $p;
    }

    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount() {
        return count($this->items);
    }

    public function printReceipt() {
        echo "=== ЧЕК ===<br>";
        echo "Товаров: " . $this->getCount() . "<br>";
        foreach ($this->items as $item) {
            echo "- {$item->title}: {$item->price} руб.<br>";
        }
        $total = $this->getTotal();
        echo "Сумма: $total руб.<br>";
        if ($total > 10000) {
            $discount = $total * 0.05;
            $final = $total - $discount;
            echo "Скидка 5%: -$discount руб.<br>";
            echo "<b>Итого: $final руб.</b><br>";
        } else {
            echo "<b>Итого: $total руб.</b><br>";
        }
        echo "===========<br>";
    }
}

$cart = new Cart();
$cart->addProduct(new Product("Смартфон", 25000));
$cart->addProduct(new Product("Наушники", 3500));
$cart->addProduct(new Product("Чехол", 800));
$cart->addProduct(new Product("Зарядка", 1200));

$cart->printReceipt();

echo "<br>Всего корзин создано: " . Cart::$totalCarts . "<br>";

$cart2 = new Cart();
$cart2->addProduct(new Product("Книга", 500));
echo "Всего корзин создано: " . Cart::$totalCarts . "<br>";
?>