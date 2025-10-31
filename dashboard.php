<?php
require_once 'db_config.php';
require_login();

$user = get_user_data();
$db = db_connect();

// Get quiz results
$stmt = $db->prepare("SELECT * FROM quiz_results WHERE user_id = ? ORDER BY quiz_date DESC LIMIT 10");
$stmt->execute([$user['id']]);
$quizzes = $stmt->fetchAll();

// Get achievements
$stmt = $db->prepare("SELECT * FROM achievements WHERE user_id = ? ORDER BY earned_at DESC");
$stmt->execute([$user['id']]);
$achievements = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Career Advisor</title>
    <link rel="stylesheet" href="app.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">🎯 Career Advisor</div>
            <div class="nav-links">
                <a href="home.php">Home</a>
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="quiz.php">Take Quiz</a>
                <a href="profile.php">Profile</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Dashboard -->
    <div class="dashboard">
        <div class="dashboard-header">
            <div>
                <h1>Welcome, <?= htmlspecialchars($user['full_name']) ?>! 👋</h1>
                <p style="color: var(--gray-600);">Track your progress and explore career paths</p>
            </div>
            <a href="quiz.php" class="btn btn-primary">Take New Quiz 🚀</a>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= count($quizzes) ?></div>
                <div class="stat-label">Quizzes Taken</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= count($achievements) ?></div>
                <div class="stat-label">Badges Earned</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= date('M Y', strtotime($user['created_at'])) ?></div>
                <div class="stat-label">Member Since</div>
            </div>
        </div>

        <!-- Quiz History -->
        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">📈 Recent Quiz Results</h2>
            <?php if (empty($quizzes)): ?>
                <div style="text-align: center; padding: 3rem; color: var(--gray-600);">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🎯</div>
                    <h3>No quizzes yet!</h3>
                    <p>Take your first career assessment to get started</p>
                    <a href="quiz.php" class="btn btn-primary" style="margin-top: 1rem;">Start Quiz</a>
                </div>
            <?php else: ?>
                <?php foreach ($quizzes as $quiz): ?>
                    <div style="padding: 1.5rem; border-bottom: 1px solid var(--gray-200); display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong style="font-size: 1.1rem;"><?= htmlspecialchars($quiz['top_career']) ?></strong>
                            <p style="color: var(--gray-600); margin-top: 0.25rem;"><?= date('M d, Y', strtotime($quiz['quiz_date'])) ?></p>
                            <?php if ($quiz['second_career']): ?>
                                <p style="color: var(--gray-600); font-size: 0.9rem;">Also: <?= htmlspecialchars($quiz['second_career']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div style="font-weight: 700; color: var(--primary);">Score: <?= $quiz['total_score'] ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Achievements -->
        <?php if (!empty($achievements)): ?>
            <div class="card" style="margin-top: 2rem;">
                <h2 style="margin-bottom: 1.5rem;">🏆 Achievements</h2>
                <div class="grid">
                    <?php foreach ($achievements as $ach): ?>
                        <div style="text-align: center; padding: 1.5rem; background: var(--gray-50); border-radius: 12px;">
                            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🏆</div>
                            <strong><?= htmlspecialchars($ach['badge_name']) ?></strong>
                            <p style="color: var(--gray-600); font-size: 0.9rem; margin-top: 0.25rem;"><?= htmlspecialchars($ach['badge_desc']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Career Advisor. All rights reserved.</p>
    </footer>
</body>
</html>
