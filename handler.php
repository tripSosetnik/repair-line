<?php

// Подключение к DB
$myuser = 'dontstopme'; // пользователь
$mypassword = 'i39fwK285fdg'; // пароль
$mydb = 'orderdb'; // название бд
$myhost = 'localhost'; // хост
$mycharset = 'utf8'; // кодировка
$pdo = new PDO("mysql:host=$myhost;dbname=$mydb;cahrset=$mycharset", $myuser, $mypassword);

 // Telegram:
$token = "8087660738:AAFCQ2vdRj1zIJsZR0u3LY4IDx96GR4etXg";
$chat_id = "-4880237124";

$strtxt1 = " Новая заявка. ";

$form_status = '0';

$us_name = $_POST["us_name"];
$us_phone = $_POST["us_phone"];
$form_id = $_POST["form_id"];
$form_town = $_POST["form_town"];
$form_url = $_POST["form_url"];
$ym_uid = $_POST["ym_uid"];
$ym_d = $_POST["ym_d"];
$ym_isad = $_POST["ym_isad"];
$ym_visorc = $_POST["ym_visorc"];
$ga_ga = $_POST["ga_ga"];
$ga_2 = $_POST["ga_2"];
$email = $_POST["email"];

$us_name = htmlspecialchars($us_name);
$us_phone = htmlspecialchars($us_phone);
$form_id = htmlspecialchars($form_id);
$form_town = htmlspecialchars($form_town);
$form_url = htmlspecialchars($form_url);
$ym_uid = htmlspecialchars($ym_uid);
$ym_d = htmlspecialchars($ym_d);
$ym_isad = htmlspecialchars($ym_isad);
$ym_visorc = htmlspecialchars($ym_visorc);
$ga_ga = htmlspecialchars($ga_ga);
$ga_2 = htmlspecialchars($ga_2);
$email = htmlspecialchars($email);

$us_name = urldecode($us_name);
$us_phone = urldecode($us_phone);
$form_id = urldecode($form_id);
$form_town = urldecode($form_town);
$form_url = urldecode($form_url);
$ym_uid = urldecode($ym_uid);
$ym_d = urldecode($ym_d);
$ym_isad = urldecode($ym_isad);
$ym_visorc = urldecode($ym_visorc);
$ga_ga = urldecode($ga_ga);
$ga_2 = urldecode($ga_2);
$email = urldecode($email);

$user =  $us_phone;

$data = date("d.m.y");
$time = date("H:i:s");

$to  = 'lad-e@yandex.by';
$to2  = 'staffimani@yandex.ru';
$subject = $phone.$strtxt1.$us_name;
$message = $msg;

$headers  = "Content-type: text/html; charset=utf8 \r\n";
$headers .= "From: repair-line.ru <tel@cj56495.tw1.ru>\r\n";
mail($to, $subject, $message, $headers);

if (mail($to2, $subject, $message, $headers)) {

$query = $pdo -> query("INSERT INTO `ord`
  (`id`, `status`, `name`, `phone`, `form`, `town`,  `data`, `time`, `email`, `page`, `ym_uid`, `ym_d`, `ym_isad`, `ym_visorc`, `ga_ga`, `ga_2`) VALUES
  (NULL, '$form_status', '$us_name', '$us_phone', '$form_id',  '$form_town', '$data', '$time', '$email','$form_url', '$ym_uid', '$ym_d', '$ym_isad', '$ym_visorc', '$ga_ga', '$ga_2')");

 echo $user; } else {   echo "<p>При отправке сообщения возникли ошибки</p><br/><a href='https://repair-line.ru/'>Вернуться на сайт</a>"; }

// telegram:
$txt = "<b>Натяжные потолки </b>%0A<b>Город: </b>".$form_town."%0A<b>Имя: </b>".$us_name."%0A<b>Телефон: </b>".$us_phone."%0A";
$sendToTelegram = fopen("https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&parse_mode=html&text={$txt}","r");

?>
