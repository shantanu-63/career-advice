<?php
require_once 'db_config.php';
require_login();
$user = get_user_data();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Quiz - Career Advisor</title>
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
                <a href="quiz.php" class="active">Take Quiz</a>
                <a href="profile.php">Profile</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Quiz Container -->
    <div class="quiz-container">
        <!-- Welcome Screen -->
        <div id="welcome" class="quiz-card">
            <div style="text-align: center;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🎯</div>
                <h1>Career Assessment Quiz</h1>
                <p style="font-size: 1.1rem; color: var(--gray-600); margin: 1rem 0 2rem;">Discover your perfect career in just 5 minutes</p>
                
                <div style="display: flex; justify-content: center; gap: 3rem; margin: 2rem 0;">
                    <div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--primary);">12</div>
                        <div style="color: var(--gray-600);">Questions</div>
                    </div>
                    <div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--primary);">5</div>
                        <div style="color: var(--gray-600);">Minutes</div>
                    </div>
                    <div>
                        <div style="font-size: 2rem; font-weight: 700; color: var(--primary);">15+</div>
                        <div style="color: var(--gray-600);">Careers</div>
                    </div>
                </div>

                <div style="background: var(--gray-50); padding: 2rem; border-radius: 12px; text-align: left; margin: 2rem 0;">
                    <h3 style="margin-bottom: 1rem;">📝 Quick Tips:</h3>
                    <ul style="list-style-position: inside; color: var(--gray-600);">
                        <li>Answer honestly based on your interests</li>
                        <li>No right or wrong answers</li>
                        <li>Choose what feels right to you</li>
                        <li>Results saved to your dashboard</li>
                    </ul>
                </div>

                <button onclick="startQuiz()" class="btn btn-primary" style="font-size: 1.2rem; padding: 1rem 2rem;">Start Quiz 🚀</button>
            </div>
        </div>

        <!-- Quiz Questions -->
        <div id="quiz" class="quiz-card" style="display: none;">
            <div class="progress-bar">
                <div class="progress-fill" id="progress"></div>
            </div>
            <div style="text-align: center; margin-bottom: 2rem; color: var(--gray-600);">
                Question <span id="current">1</span> of 12
            </div>
            <div id="question"></div>
            <div style="display: flex; justify-content: space-between; margin-top: 2rem;">
                <button onclick="prevQuestion()" id="prevBtn" class="btn btn-outline" disabled>← Previous</button>
                <button onclick="nextQuestion()" id="nextBtn" class="btn btn-primary" disabled>Next →</button>
                <button onclick="confirmSubmit()" id="submitBtn" class="btn btn-primary" style="display: none;">Submit Quiz</button>
            </div>
        </div>

        <!-- Results -->
        <div id="results" class="quiz-card" style="display: none;">
            <div style="text-align: center;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🎉</div>
                <h1>Quiz Complete!</h1>
                <p style="color: var(--gray-600); margin-bottom: 2rem;">Here are your top career matches</p>
            </div>
            <div id="resultsContent"></div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="dashboard.php" class="btn btn-primary">View Dashboard</a>
                <button onclick="location.reload()" class="btn btn-outline">Take Another Quiz</button>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 2rem; border-radius: 16px; max-width: 400px; text-align: center;">
            <h2 style="margin-bottom: 1rem;">⚠️ Submit Quiz?</h2>
            <p style="color: var(--gray-600); margin-bottom: 1.5rem;">Are you sure you want to submit? You cannot change answers after submission.</p>
            <button onclick="cancelSubmit()" class="btn btn-outline">Cancel</button>
            <button onclick="submitQuiz()" class="btn btn-primary">Yes, Submit</button>
        </div>
    </div>

    <script src="quiz.js"></script>
</body>
</html>
