<?php
include "db.php";

$client_id = $_GET['client_id'] ?? null;

if (!$client_id) {
    die("Ссылка на голосование не доступна. Свяжитесь с нами по телефону");
}

$check = $conn->prepare("SELECT name FROM clients WHERE client_id = ?");
$check->bind_param("s", $client_id);
$check->execute();
$check->store_result();
$check->bind_result($name);

if ($check->num_rows === 0) {
    echo "Ссылка на голосование не доступна. Свяжитесь с нами по телефону.";
    exit;
}

$check->fetch();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h2 { color: #333; }
        .form-box { border: 1px solid #ccc; padding: 15px; max-width: 400px; }

        .stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        .stars input {
            display: none;
        }
        .stars label {
            font-size: 28px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.2s;
        }
        .stars input:checked ~ label {
            color: gold;
        }
        .stars label:hover,
        .stars label:hover ~ label {
            color: gold;
        }

        textarea { width: 100%; height: 80px; margin-top: 10px; }
        button { margin-top: 10px; padding: 6px 12px; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Оставить отзыв для клиента: <?php echo htmlspecialchars($name); ?></h2>
        <form action="submit.php" method="post">
            <input type="hidden" name="client_id" value="<?php echo htmlspecialchars($client_id); ?>">

            <label>Оценка:</label>
            <div class="stars">
                <input type="radio" id="star5" name="rating" value="5" required><label for="star5">★</label>
                <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
            </div>

            <label>Комментарий:</label><br>
            <textarea name="comment"></textarea><br>

            <button type="submit">Отправить отзыв</button>
        </form>
    </div>
</body>
</html>
