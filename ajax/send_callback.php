<?php
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);

    if (empty($name) || empty($phone)) {
        echo json_encode(['success' => false, 'error' => 'Заполните все поля']);
        die();
    }

    $event = new CEvent;
    $fields = array(
        'NAME' => $name,
        'PHONE' => $phone,
        'EMAIL' => 'admin@adreamw8.beget.tech',
        'DATE' => date('d.m.Y H:i:s')
    );

    if ($event->Send('CALLBACK_FORM', SITE_ID, $fields)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Ошибка отправки']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_after.php');
?>
