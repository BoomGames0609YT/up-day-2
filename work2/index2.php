<?php
class GameCharacter {
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name) {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Персонаж $name создан (HP: {$this->hp}, уровень: {$this->level})";
    }

    public function takeDamage($dmg) {
        $this->hp = max(0, $this->hp - $dmg);
        $this->log[] = "Получен урон $dmg. Текущее HP: {$this->hp}";
    }

    public function heal($amount) {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $this->log[] = "Лечение +$amount. Текущее HP: {$this->hp}";
    }

    public function levelUp() {
        $this->level++;
        $this->log[] = "Уровень повышен до {$this->level}";
    }

    public function __toString() {
        return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
    }

    public function __call($name, $args) {
        if (str_starts_with($name, "attackWith")) {
            $weapon = substr($name, 10);
            $dmg = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $enemy = $args[0] ?? "неизвестный враг";
            $this->log[] = "Атака оружием $weapon: урон $dmg по '$enemy'";
            return "Атака оружием $weapon: урон $dmg по '$enemy'";
        }
        return "Такой способности нет";
    }

    public function printLog() {
        echo "<ol>";
        foreach ($this->log as $entry) {
            echo "<li>$entry</li>";
        }
        echo "</ol>";
    }
}

$hero = new GameCharacter("Артур");

echo $hero->attackWithSword("Гоблин") . "<br>";
echo $hero->attackWithAxe("Орк") . "<br>";
echo $hero->attackWithBow("Тролль") . "<br>";

$hero->takeDamage(20);
$hero->heal(15);
$hero->levelUp();

echo "<br>" . $hero . "<br><br>";

echo "<h3>Журнал событий:</h3>";
$hero->printLog();
?>