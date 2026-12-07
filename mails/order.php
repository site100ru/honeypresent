<?php

session_start();

require_once explode( 'wp-content', __FILE__ )[0] . 'wp-load.php'; // Путь в корневую папку и к файлу wp-load.php
	
$win = "true";
$name = $_POST['name'];
$tel = $_POST['tel'];	
	
$mailTo = []; // Заполнить, если почта отличается от указанной в настройках темы. Пустой [] — письмо уйдёт на почту из настроек темы (Внешний вид → Настроить → Контакты)

mytheme_send_mail(
	"Заказ обратного звонка на рассчет с сайта медовые-подарки.рф.",
	"Потенциальный клиент ".$name." просит перезвонить Вас на номер " . $tel,
	[],
	$mailTo
);

$_SESSION['win'] = 1;
$_SESSION['recaptcha'] = '<p class="text-light">Спасибо, что Вы обратились именно к нам. Мы свяжемся с Вами в ближайшее время.</p>';
header("Location: ".$_SERVER['HTTP_REFERER']);