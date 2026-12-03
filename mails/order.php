<?php

session_start();

require_once explode( 'wp-content', __FILE__ )[0] . 'wp-load.php'; // Путь в корневую папку и к файлу wp-load.php
	
$win = "true";
$name = $_POST['name'];
$tel = $_POST['tel'];	
	
wp_mail(
	"honey.ryazan@yandex.ru",
	"Заказ обратного звонка на рассчет с сайта медовые-подарки.рф.",
	"Потенциальный клиент ".$name." просит перезвонить Вас на номер " . $tel
);

$_SESSION['win'] = 1;
$_SESSION['recaptcha'] = '<p class="text-light">Спасибо, что Вы обратились именно к нам. Мы свяжемся с Вами в ближайшее время.</p>';
header("Location: ".$_SERVER['HTTP_REFERER']);