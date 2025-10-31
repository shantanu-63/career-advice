<?php
require_once 'db_config.php';
require_login();

$user = get_user_data();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($full_name) || empty($email)) {
        $error = 'Name and email are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        try {
            $db = db_connect();
            
            // Check if email is taken
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user['id']]);
            
            if ($stmt->fetch()) {
                $error = 'Email already in use';
            } else {
                $stmt = $db->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
                $stmt->execute([$full_name, $email, $user['id']]);
                $message = 'Profile updated successfully!';
                $user = get_user_data(); // Refresh
            }
        } catch (PDOException $e) {
            $error = 'Update failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Career Advisor</title>
    <link rel="stylesheet" href="app.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">🎯 Career Advisor</div>
            <div class="nav-links">
                <a href="home.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="quiz.php">Take Quiz</a>
                <a href="profile.php" class="active">Profile</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Profile -->
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto;">
            <div class="card">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <div style="width: 100px; height: 100px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 700; margin: 0 auto 1rem;"><?= strtoupper(substr($user['full_name'], 0, 1)) ?></div>
                    <h1><?= htmlspecialchars($user['full_name']) ?></h1>
                    <p style="color: var(--gray-600);">@<?= htmlspecialchars($user['username']) ?></p>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <h2 style="margin-bottom: 1.5rem;">Edit Profile</h2>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                        <small style="color: var(--gray-600);">Username cannot be changed</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Update Profile</button>
                </form>
            </div>

            <!-- Account Info -->
            <div class="card" style="margin-top: 2rem;">
                <h3 style="margin-bottom: 1rem;">Account Information</h3>
                <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--gray-200);">
                    <span style="color: var(--gray-600);">Member Since:</span>
                    <strong><?= date('F d, Y', strtotime($user['created_at'])) ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--gray-200);">
                    <span style="color: var(--gray-600);">Last Login:</span>
                    <strong><?= $user['last_login'] ? date('M d, Y g:i A', strtotime($user['last_login'])) : 'N/A' ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 0.75rem 0;">
                    <span style="color: var(--gray-600);">Total Quizzes:</span>
                    <strong><?= $user['total_quizzes'] ?></strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Career Advisor. All rights reserved.</p>
    </footer>
</body>
</html>
