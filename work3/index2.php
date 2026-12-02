<?php

trait Formatter {
    public static $uppercase = true;

    public function format($text) {
        $date = date("d.m.Y H:i");
        $result = "[$date] $text";
        if (self::$uppercase) {
            $result = mb_strtoupper($result);
        }
        return $result;
    }
}

interface Notifiable {
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable {
    use Formatter;

    protected $recipient;

    public function __construct($recipient) {
        $this->recipient = $recipient;
    }

    public function log($message) {
        echo $this->format($message) . "<br>";
    }

    abstract public function send($message);
    abstract public function getChannel();
}

class EmailNotification extends Notification {
    public function send($message) {
        echo "Письмо отправлено на {$this->recipient}: $message<br>";
    }

    public function getChannel() {
        return "Email";
    }
}

class SmsNotification extends Notification {
    public function send($message) {
        echo "SMS на номер {$this->recipient}: $message<br>";
    }

    public function getChannel() {
        return "SMS";
    }
}

class PushNotification extends Notification {
    public function send($message) {
        echo "Push-уведомление для {$this->recipient}: $message<br>";
    }

    public function getChannel() {
        return "Push";
    }
}

function notifyAll(array $channels, $message) {
    foreach ($channels as $channel) {
        $channel->send($message);
        $channel->log("Сообщение отправлено через " . $channel->getChannel());
    }
}

$channels = [
    new EmailNotification("student@college.ru"),
    new SmsNotification("+79001234567"),
    new PushNotification("user_42")
];

notifyAll($channels, "Завтра переносится пара по информатике");
?>