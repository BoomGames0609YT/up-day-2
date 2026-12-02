<?php
class Book {
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        $this->setYear($year);
        $this->pages = $pages;
    }

    public function getInfo() {
        $y = $this->year == 0 ? 'год неизвестен' : $this->year . ' г.';
        $info = "\"{$this->title}\", {$this->author}, {$y}, {$this->pages} стр.";
        if ($this->isThick()) {
            $info .= " — объёмное издание";
        }
        return $info;
    }

    public function isThick() {
        return $this->pages > 500;
    }

    public function getYear() {
        return $this->year;
    }

    public function setYear($y) {
        if ($y >= 1450 && $y <= (int)date('Y')) {
            $this->year = $y;
        } else {
            $this->year = 0;
        }
    }
}

$book1 = new Book("Война и мир", "Л. Н. Толстой", 1869, 1225);
$book2 = new Book("Колобок", "Народ", 1850, 12);
$book3 = new Book("PHP для чайников", "Иван Петров", 2024, 640);

echo $book1->getInfo() . "<br>";
echo $book2->getInfo() . "<br>";
echo $book3->getInfo() . "<br>";

echo "<br>Проверка сеттера:<br>";
$book2->setYear(2030);
echo "После setYear(2030): " . $book2->getYear() . " (должно быть 0)<br>";
$book2->setYear(1990);
echo "После setYear(1990): " . $book2->getYear() . "<br>";
?>