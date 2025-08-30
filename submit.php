<?php
include "db.php";

$client_id = $_POST['client_id'] ?? null;
$rating = $_POST['rating'] ?? null;
$comment = $_POST['comment'] ?? "";

if (!$client_id || !$rating) {
    die("Ошибка: не все данные заполнены.");
}

if ($rating < 1 || $rating > 5) {
    die("Ошибка: неверная оценка.");
}

if (strlen($comment) > 500) {
    die("Ошибка: комментарий слишком длинный.");
}

$stmt = $conn->prepare("INSERT INTO feedback (client_id, rating, comment) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $client_id, $rating, $comment);

if ($stmt->execute()) {
    echo "Спасибо за ваш отзыв!";
} else {
    echo "Ошибка при сохранении отзыва.";
}
?>
