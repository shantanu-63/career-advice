<?php
require_once 'db_config.php';
$user = get_user_data();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Advisor - Find Your Perfect Career</title>
    <link rel="stylesheet" href="app.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">🎯 Career Advisor</div>
            <div class="nav-links">
                <a href="home.php" class="active">Home</a>
                <?php if ($user): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="quiz.php">Take Quiz</a>
                    <a href="profile.php">Profile</a>
                    <a href="logout.php" class="btn-logout">Logout</a>
                <?php else: ?>
                    <a href="log.php">Login</a>
                    <a href="reg.php" class="btn-primary">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Discover Your Perfect Career Path</h1>
        <p>Take our smart 12-question assessment and get personalized career recommendations</p>
        <div class="hero-buttons">
            <?php if ($user): ?>
                <a href="quiz.php" class="btn btn-primary" style="background: white; color: var(--primary);">Start Quiz Now 🚀</a>
                <a href="dashboard.php" class="btn btn-outline" style="color: white; border-color: white;">View Dashboard</a>
            <?php else: ?>
                <a href="reg.php" class="btn btn-primary" style="background: white; color: var(--primary);">Get Started Free 🚀</a>
                <a href="log.php" class="btn btn-outline" style="color: white; border-color: white;">Sign In</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features -->
    <div class="container">
        <h2 style="text-align: center; font-size: 2.5rem; margin-bottom: 3rem;">Why Choose Us?</h2>
        <div class="grid">
            <div class="card">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🧠</div>
                <h3>Smart Assessment</h3>
                <p>12 carefully designed questions analyze your skills, interests, and personality for accurate matches.</p>
            </div>
            <div class="card">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📊</div>
                <h3>Progress Tracking</h3>
                <p>Monitor your quiz history and see how your career preferences evolve over time.</p>
            </div>
            <div class="card">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🏆</div>
                <h3>Achievements</h3>
                <p>Earn badges and rewards as you explore different career paths.</p>
            </div>
            <div class="card">
                <div style="font-size: 3rem; margin-bottom: 1rem;">💼</div>
                <h3>15+ Careers</h3>
                <p>Explore diverse paths in tech, healthcare, business, creative fields, and more.</p>
            </div>
            <div class="card">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🔒</div>
                <h3>Secure & Private</h3>
                <p>Your data is encrypted and protected. We never share your information.</p>
            </div>
            <div class="card">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📱</div>
                <h3>Mobile Ready</h3>
                <p>Take quizzes and view results on any device, anywhere.</p>
            </div>
        </div>
    </div>

    <!-- How It Works -->
    <div class="container" style="text-align: center;">
        <h2 style="font-size: 2.5rem; margin-bottom: 3rem;">How It Works</h2>
        <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div>
                <div style="width: 60px; height: 60px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; margin: 0 auto 1rem;">1</div>
                <h3>Create Account</h3>
                <p style="color: var(--gray-600);">Sign up in 30 seconds</p>
            </div>
            <div>
                <div style="width: 60px; height: 60px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; margin: 0 auto 1rem;">2</div>
                <h3>Take Quiz</h3>
                <p style="color: var(--gray-600);">Answer 12 questions</p>
            </div>
            <div>
                <div style="width: 60px; height: 60px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; margin: 0 auto 1rem;">3</div>
                <h3>Get Results</h3>
                <p style="color: var(--gray-600);">View career matches</p>
            </div>
            <div>
                <div style="width: 60px; height: 60px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; margin: 0 auto 1rem;">4</div>
                <h3>Track Progress</h3>
                <p style="color: var(--gray-600);">Earn achievements</p>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="hero" style="margin-top: 4rem;">
        <h2 style="font-size: 2.5rem;">Ready to Find Your Dream Career?</h2>
        <p>Join thousands who discovered their perfect path</p>
        <?php if (!$user): ?>
            <a href="reg.php" class="btn btn-primary" style="background: white; color: var(--primary); font-size: 1.1rem;">Start Your Journey Now 🎯</a>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Career Advisor. All rights reserved.</p>
        <p style="margin-top: 0.5rem; opacity: 0.8;">Built with ❤️ for your success</p>
    </footer>
</body>
</html>
