<?php
 interface NotificationInterface{
    public function send($message);
 }
 class EmailNotification implements NotificationInterface{
    public function send($message){
        return "Sending email: $message<br>";
    }
 }
 function notify(NotificationInterface $notification, $msg){
    echo $notification->send($msg);
 }
    $emailNotification1 = new EmailNotification();
    notify($emailNotification1, "Welcome!");
?>


