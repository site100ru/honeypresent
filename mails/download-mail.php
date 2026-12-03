<?php

session_start();

require_once explode( 'wp-content', __FILE__ )[0] . 'wp-load.php'; // Путь в корневую папку и к файлу wp-load.php

$name = $_POST['name'];
$tel = $_POST['tel'];
$email = isset( $_POST['email'] ) ? $_POST['email'] : 'Не указан';

// Отправляем письма
wp_mail(
	"honey.ryazan@yandex.ru",
	"Скачивание файла с сайта медовые-подарки.рф.",
	"Клиент ".$name." скачал файл. Телефон: " . $tel . ", Email: " . $email
);

$_SESSION['win'] = 1;
$_SESSION['recaptcha'] = '<p class="text-light">Скачивание начнется через несколько секунд.</p><p class="text-light">Спасибо, уже пошли точить для вас бочонки</p>';

header("Location: ".$_SERVER['HTTP_REFERER']);
exit;