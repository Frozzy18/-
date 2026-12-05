<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/config.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не разрешён']);
    exit;
}


$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Некорректные данные']);
    exit;
}

$fullName = trim($input['fullName'] ?? '');
$phone    = trim($input['phone'] ?? '');
$email    = trim($input['email'] ?? '');
$courseId = (int)($input['course'] ?? 0);
$consent  = !empty($input['consent']);


$errors = [];
if (!preg_match('/^[А-Яа-яЁё\s-]{2,}$/u', $fullName)) $errors[] = 'ФИО';
if (!preg_match('/^\+7\(\d{3}\) \d{3} \d{2} \d{2}$/', $phone)) $errors[] = 'Телефон';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email';
if ($courseId <= 0) $errors[] = 'Курс';
if (!$consent) $errors[] = 'Согласие на обработку ПД';

if ($errors) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Проверьте поля: ' . implode(', ', $errors)
    ]);
    exit;
}

try {
    $pdo = getPDO();

    
    $stmt = $pdo->prepare('SELECT id FROM courses WHERE id = ?');
    $stmt->execute([$courseId]);
    if (!$stmt->fetchColumn()) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Курс не найден']);
        exit;
    }

    $pdo->beginTransaction();

    $stmt = $pdo->prepare('SELECT id FROM clients WHERE phone = ? LIMIT 1');
    $stmt->execute([$phone]);
    $clientId = $stmt->fetchColumn();

    if (!$clientId) {
        $ins = $pdo->prepare('INSERT INTO clients (full_name, phone, email) VALUES (?, ?, ?)');
        $ins->execute([$fullName, $phone, $email]);
        $clientId = (int)$pdo->lastInsertId();
    } else {
    
        $upd = $pdo->prepare('UPDATE clients SET full_name = ?, email = ? WHERE id = ?');
        $upd->execute([$fullName, $email, $clientId]);
    }


    $app = $pdo->prepare('INSERT INTO applications (client_id, course_id, status) VALUES (?, ?, "новая")');
    $app->execute([$clientId, $courseId]);

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Заявка сохранена',
        'application_id' => (int)$pdo->lastInsertId()
    ]);
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка сервера: ' . $e->getMessage()
    ]);
}