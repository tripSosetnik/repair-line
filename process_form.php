<?php
header('Content-Type: application/json');

// Настройки базы данных
$host = 'localhost';
$dbname = 'orderdb';
$username = 'dontstopme';
$password = 'i39fwK285fdg';
$mycharset = 'utf8'; 
// Ответ по умолчанию
$response = ['success' => false, 'message' => ''];

try {
    // Проверяем метод запроса
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Неверный метод запроса');
    }

    // Получаем и валидируем данные
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Проверяем обязательные поля
    if (empty($phone)) {
        throw new Exception('Введите номер телефона');
    }

    // Подключаемся к базе данных
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Подготавливаем SQL запрос
    $sql = "INSERT INTO feedback (name, phone, message, created_at) 
            VALUES (:name, :phone, :message, NOW())";
    
    $stmt = $pdo->prepare($sql);
    
    // Выполняем запрос
    $stmt->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':message' => $message
    ]);

    // Успешный ответ
    $response['success'] = true;
    $response['message'] = 'Ваше сообщение успешно отправлено!';

} catch (PDOException $e) {
    // Ошибка базы данных
    error_log("Database error: " . $e->getMessage());
    $response['message'] = 'Ошибка базы данных. Попробуйте позже.';
} catch (Exception $e) {
    // Другие ошибки
    $response['message'] = $e->getMessage();
}
 throw new Exception('Введите номер телефона');
// Возвращаем JSON ответ
echo json_encode($response);
?>