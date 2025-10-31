<?php
require_once 'db_config.php';
require_login();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit(json_encode(['error' => 'Method not allowed']));
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['top'])) {
    http_response_code(400);
    exit(json_encode(['error' => 'Invalid data']));
}

try {
    $db = db_connect();
    
    // Insert quiz result
    $stmt = $db->prepare("INSERT INTO quiz_results (user_id, top_career, second_career, third_career, total_score) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        get_user_id(),
        $data['top'],
        $data['second'] ?? null,
        $data['third'] ?? null,
        $data['score']
    ]);
    
    // Update user quiz count
    $stmt = $db->prepare("UPDATE users SET total_quizzes = total_quizzes + 1 WHERE id = ?");
    $stmt->execute([get_user_id()]);
    
    // Check for achievements
    $stmt = $db->prepare("SELECT total_quizzes FROM users WHERE id = ?");
    $stmt->execute([get_user_id()]);
    $user = $stmt->fetch();
    
    $badges = [];
    if ($user['total_quizzes'] == 1) {
        $badges[] = ['First Steps', 'Completed your first career quiz!'];
    }
    if ($user['total_quizzes'] == 5) {
        $badges[] = ['Explorer', 'Completed 5 career assessments!'];
    }
    if ($user['total_quizzes'] == 10) {
        $badges[] = ['Career Seeker', 'Completed 10 career assessments!'];
    }
    
    foreach ($badges as $badge) {
        $stmt = $db->prepare("INSERT IGNORE INTO achievements (user_id, badge_name, badge_desc) VALUES (?, ?, ?)");
        $stmt->execute([get_user_id(), $badge[0], $badge[1]]);
    }
    
    echo json_encode(['success' => true, 'badges' => count($badges)]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save results']);
}
?>
