<?php
// Start session to store user progress
session_start();

// Initialize session variables if not set
if (!isset($_SESSION['day_progress'])) {
    $_SESSION['day_progress'] = [
        'current_day' => 1,
        'total_focus_time' => 0,
        'completed_pomodoros' => 0,
        'completed_tasks' => 0,
        'streak_days' => 0,
        'last_access_date' => date('Y-m-d')
    ];
}

// Check for day reset or increment
$today = date('Y-m-d');
if ($_SESSION['day_progress']['last_access_date'] !== $today) {
    $last_date = new DateTime($_SESSION['day_progress']['last_access_date']);
    $current_date = new DateTime($today);
    $interval = $last_date->diff($current_date);
    
    // If user accessed yesterday, increment streak
    if ($interval->days === 1) {
        $_SESSION['day_progress']['streak_days']++;
        $_SESSION['day_progress']['current_day']++;
    } else if ($interval->days > 1) {
        // Reset streak if gap more than 1 day
        $_SESSION['day_progress']['streak_days'] = 1;
        $_SESSION['day_progress']['current_day'] = 1;
    }
    
    $_SESSION['day_progress']['last_access_date'] = $today;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_stats'])) {
        $_SESSION['day_progress']['total_focus_time'] += intval($_POST['focus_time']);
        $_SESSION['day_progress']['completed_pomodoros'] += intval($_POST['pomodoros']);
        $_SESSION['day_progress']['completed_tasks'] += intval($_POST['tasks']);
    }
    
    if (isset($_POST['reset_day'])) {
        $_SESSION['day_progress']['current_day']++;
        $_SESSION['day_progress']['total_focus_time'] = 0;
        $_SESSION['day_progress']['completed_pomodoros'] = 0;
        $_SESSION['day_progress']['completed_tasks'] = 0;
    }
}

// White noise presets
$whiteNoisePresets = [
    'rain' => ['name' => 'Rainfall', 'icon' => 'fa-cloud-rain', 'color' => '#3b82f6'],
    'waves' => ['name' => 'Ocean Waves', 'icon' => 'fa-water', 'color' => '#06b6d4'],
    'forest' => ['name' => 'Forest', 'icon' => 'fa-tree', 'color' =>#10b981'],
    'fireplace' => ['name' => 'Fireplace', 'icon' => 'fa-fire', 'color' => '#ef4444'],
    'coffee' => ['name' => 'Coffee Shop', 'icon' => 'fa-mug-hot', 'color' => '#92400e'],
    'white' => ['name' => 'White Noise', 'icon' => 'fa-volume-up', 'color' => '#6b7280']
];

// Focus music playlists
$focusMusic = [
    'classical' => ['name' => 'Classical', 'icon' => 'fa-music', 'color' => '#8b5cf6'],
    'lofi' => ['name' => 'Lo-fi Beats', 'icon' => 'fa-headphones', 'color' => '#ec4899'],
    'ambient' => ['name' => 'Ambient', 'icon' => 'fa-satellite-dish', 'color' => '#0ea5e9'],
    'instrumental' => ['name' => 'Instrumental', 'icon' => 'fa-guitar', 'color' => '#f59e0b']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow Pro - Advanced Pomodoro Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
            --accent: #06b6d4;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1f2937;
            --light: #f9fafb;
            --gray: #6b7280;
            --light-gray: #e5e7eb;
            --card-bg: rgba(255, 255, 255, 0.95);
            --gradient-primary: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            --gradient-secondary: linear-gradient(135deg, #06b6d4 0%, #10b981 100%);
            --gradient-dark: linear-gradient(135deg, #1f2937 0%, #374151 100%);
        }

        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #fef7ff 100%);
            color: var(--dark);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(139, 92, 246, 0.1) 0%, transparent 50%);
            z-index: -1;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header & Navigation */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 0;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .logo-text h1 {
            font-size: 2.5rem;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .logo-text p {
            color: var(--gray);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .day-counter {
            background: var(--card-bg);
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .day-counter h2 {
            color: var(--primary);
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .day-number {
            font-size: 2.2rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1;
        }

        .day-label {
            font-size: 0.9rem;
            color: var(--gray);
            font-weight: 500;
        }

        /* Main Content Grid */
        .main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        @media (max-width: 1200px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Cards */
        .card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--dark);
            font-size: 1.4rem;
            font-weight: 600;
        }

        .card-title i {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        /* Timer Section */
        .timer-container {
            grid-column: span 2;
        }

        .timer-display {
            text-align: center;
            margin: 30px 0;
        }

        .time {
            font-size: 7rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-family: 'Courier New', monospace;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            letter-spacing: -3px;
        }

        .timer-state {
            display: inline-block;
            padding: 10px 25px;
            background: var(--gradient-primary);
            color: white;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .timer-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 30px 0;
        }

        .btn {
            padding: 16px 32px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
        }

        .btn-secondary {
            background: white;
            color: var(--dark);
            border: 2px solid var(--light-gray);
        }

        .btn-secondary:hover {
            background: var(--light);
            border-color: var(--primary);
        }

        .btn-danger {
            background: var(--gradient-secondary);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Progress Section */
        .progress-container {
            margin-top: 20px;
        }

        .progress-bar {
            height: 12px;
            background: var(--light-gray);
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .progress-fill {
            height: 100%;
            background: var(--gradient-primary);
            width: 0%;
            border-radius: 6px;
            transition: width 0.5s ease;
        }

        .cycle-dots {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .cycle-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--light-gray);
            transition: all 0.3s ease;
        }

        .cycle-dot.active {
            background: var(--success);
            transform: scale(1.3);
        }

        .cycle-dot.break {
            background: var(--accent);
            transform: scale(1.3);
        }

        /* White Noise & Music Section */
        .sound-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .sound-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .sound-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .sound-card.active {
            border-color: var(--primary);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.2);
        }

        .sound-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
            color: white;
        }

        .sound-name {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .sound-desc {
            font-size: 0.85rem;
            color: var(--gray);
        }

        /* Task Management */
        .task-input-container {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        .task-input {
            flex: 1;
            padding: 16px 20px;
            border: 2px solid var(--light-gray);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .task-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .task-list {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .task-item {
            display: flex;
            align-items: center;
            padding: 18px;
            background: white;
            border-radius: 12px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
            border-left: 5px solid var(--primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .task-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .task-item.completed {
            opacity: 0.8;
            border-left-color: var(--success);
        }

        .task-checkbox {
            width: 22px;
            height: 22px;
            margin-right: 15px;
            cursor: pointer;
            accent-color: var(--success);
        }

        .task-text {
            flex: 1;
            font-size: 1.05rem;
            font-weight: 500;
        }

        .task-item.completed .task-text {
            text-decoration: line-through;
            color: var(--gray);
        }

        .task-actions {
            display: flex;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .task-item:hover .task-actions {
            opacity: 1;
        }

        .task-actions button {
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 1.1rem;
            transition: color 0.2s;
            padding: 5px;
            border-radius: 5px;
        }

        .task-actions button:hover {
            color: var(--dark);
            background: var(--light-gray);
        }

        /* Stats Dashboard */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .stat-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
            color: white;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .stat-label {
            color: var(--gray);
            font-weight: 600;
            font-size: 1rem;
        }

        /* Footer */
        footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid var(--light-gray);
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Audio Player */
        .audio-player {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--card-bg);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            width: 350px;
            z-index: 100;
            display: none;
        }

        .audio-player.active {
            display: block;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { transform: translateY(100px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .player-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .player-controls {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 15px;
        }

        .volume-slider {
            flex: 1;
            height: 6px;
            -webkit-appearance: none;
            background: var(--light-gray);
            border-radius: 3px;
            outline: none;
        }

        .volume-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            background: var(--primary);
            border-radius: 50%;
            cursor: pointer;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
            
            .timer-controls {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
            
            .time {
                font-size: 5rem;
            }
            
            .audio-player {
                width: calc(100% - 40px);
                right: 20px;
                left: 20px;
            }
        }

        /* Animations */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--light-gray);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-brain"></i>
                </div>
                <div class="logo-text">
                    <h1>StudyFlow Pro</h1>
                    <p>Advanced Pomodoro & Focus Manager</p>
                </div>
            </div>
            
            <div class="day-counter">
                <h2>Day <?php echo $_SESSION['day_progress']['current_day']; ?></h2>
                <div class="day-number"><?php echo $_SESSION['day_progress']['current_day']; ?></div>
                <div class="day-label">of Study Journey</div>
            </div>
        </header>

        <div class="main-grid">
            <!-- Timer Section -->
            <div class="card timer-container">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-hourglass-half"></i>
                        <span>Pomodoro Timer</span>
                    </div>
                    <div class="timer-state" id="timerState">Focus Session</div>
                </div>
                
                <div class="timer-display">
                    <div class="time" id="timerDisplay">25:00</div>
                </div>
                
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    
                    <div class="cycle-dots" id="cycleDots">
                        <!-- Cycle dots will be added by JavaScript -->
                    </div>
                </div>
                
                <div class="timer-controls">
                    <button class="btn btn-primary" id="startBtn">
                        <i class="fas fa-play"></i> Start Session
                    </button>
                    <button class="btn btn-secondary" id="pauseBtn" disabled>
                        <i class="fas fa-pause"></i> Pause
                    </button>
                    <button class="btn btn-danger" id="resetBtn">
                        <i class="fas fa-redo"></i> Reset Timer
                    </button>
                    <button class="btn btn-primary" id="skipBtn">
                        <i class="fas fa-forward"></i> Skip
                    </button>
                </div>
                
                <div style="display: flex; justify-content: center; gap: 30px; margin-top: 20px;">
                    <div class="setting">
                        <label for="focusTime">Focus (min)</label>
                        <input type="number" id="focusTime" min="1" max="90" value="25" style="width: 80px; padding: 10px; border-radius: 8px; border: 2px solid var(--light-gray);">
                    </div>
                    <div class="setting">
                        <label for="shortBreak">Short Break (min)</label>
                        <input type="number" id="shortBreak" min="1" max="30" value="5" style="width: 80px; padding: 10px; border-radius: 8px; border: 2px solid var(--light-gray);">
                    </div>
                    <div class="setting">
                        <label for="longBreak">Long Break (min)</label>
                        <input type="number" id="longBreak" min="1" max="60" value="15" style="width: 80px; padding: 10px; border-radius: 8px; border: 2px solid var(--light-gray);">
                    </div>
                </div>
            </div>

            <!-- White Noise Section -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-volume-up"></i>
                        <span>Focus Sounds</span>
                    </div>
                </div>
                
                <div class="sound-grid" id="whiteNoiseGrid">
                    <?php foreach ($whiteNoisePresets as $id => $preset): ?>
                    <div class="sound-card" data-sound="<?php echo $id; ?>" data-type="noise">
                        <div class="sound-icon" style="background: <?php echo $preset['color']; ?>">
                            <i class="fas <?php echo $preset['icon']; ?>"></i>
                        </div>
                        <div class="sound-name"><?php echo $preset['name']; ?></div>
                        <div class="sound-desc">Background noise</div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="margin-top: 25px;">
                    <div class="card-title" style="margin-bottom: 15px;">
                        <i class="fas fa-music"></i>
                        <span>Focus Music</span>
                    </div>
                    
                    <div class="sound-grid" id="musicGrid">
                        <?php foreach ($focusMusic as $id => $music): ?>
                        <div class="sound-card" data-sound="<?php echo $id; ?>" data-type="music">
                            <div class="sound-icon" style="background: <?php echo $music['color']; ?>">
                                <i class="fas <?php echo $music['icon']; ?>"></i>
                            </div>
                            <div class="sound-name"><?php echo $music['name']; ?></div>
                            <div class="sound-desc">Study playlist</div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Tasks Section -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-tasks"></i>
                        <span>Day <?php echo $_SESSION['day_progress']['current_day']; ?> Tasks</span>
                    </div>
                </div>
                
                <div class="task-input-container">
                    <input type="text" class="task-input" id="taskInput" placeholder="Add a revision task for today...">
                    <button class="btn btn-primary" id="addTaskBtn">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                
                <div class="task-list" id="taskList">
                    <!-- Tasks will be added by JavaScript -->
                </div>
            </div>
        </div>

        <!-- Stats Dashboard -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--gradient-primary)">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value" id="totalFocusTime"><?php echo $_SESSION['day_progress']['total_focus_time']; ?>m</div>
                <div class="stat-label">Total Focus Time</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--gradient-secondary)">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value" id="completedPomodoros"><?php echo $_SESSION['day_progress']['completed_pomodoros']; ?></div>
                <div class="stat-label">Pomodoros Completed</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%)">
                    <i class="fas fa-fire"></i>
                </div>
                <div class="stat-value"><?php echo $_SESSION['day_progress']['streak_days']; ?> Days</div>
                <div class="stat-label">Current Streak</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #06b6d4 100%)">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-value" id="completedTasks"><?php echo $_SESSION['day_progress']['completed_tasks']; ?></div>
                <div class="stat-label">Tasks Completed</div>
            </div>
        </div>

        <footer>
            <p>StudyFlow Pro &copy; <?php echo date('Y'); ?> | Day <?php echo $_SESSION['day_progress']['current_day']; ?> of Your Study Journey | Stay Focused!</p>
            <form method="POST" style="margin-top: 10px;">
                <button type="submit" name="reset_day" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.9rem;">
                    <i class="fas fa-calendar-plus"></i> Start New Day
                </button>
            </form>
        </footer>
    </div>

    <!-- Audio Player -->
    <div class="audio-player" id="audioPlayer">
        <div class="player-header">
            <h3 id="playerTitle">No Sound Selected</h3>
            <button id="closePlayer" style="background: none; border: none; color: var(--gray); cursor: pointer; font-size: 1.2rem;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <audio id="audioElement" controls style="width: 100%;"></audio>
        <div class="player-controls">
            <span style="color: var(--gray);"><i class="fas fa-volume-up"></i></span>
            <input type="range" class="volume-slider" id="volumeSlider" min="0" max="1" step="0.1" value="0.5">
            <span style="color: var(--gray); font-size: 0.9rem;" id="volumeText">50%</span>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Timer functionality
            const timerDisplay = document.getElementById('timerDisplay');
            const timerState = document.getElementById('timerState');
            const startBtn = document.getElementById('startBtn');
            const pauseBtn = document.getElementById('pauseBtn');
            const resetBtn = document.getElementById('resetBtn');
            const skipBtn = document.getElementById('skipBtn');
            const progressFill = document.getElementById('progressFill');
            const cycleDots = document.getElementById('cycleDots');
            
            // Stats elements
            const totalFocusTimeEl = document.getElementById('totalFocusTime');
            const completedPomodorosEl = document.getElementById('completedPomodoros');
            const completedTasksEl = document.getElementById('completedTasks');
            
            let timer;
            let timeLeft;
            let isRunning = false;
            let isFocusTime = true;
            let currentCycle = 0;
            const totalCycles = 4;
            
            let totalFocusTime = <?php echo $_SESSION['day_progress']['total_focus_time']; ?>;
            let completedPomodoros = <?php echo $_SESSION['day_progress']['completed_pomodoros']; ?>;
            let completedTasks = <?php echo $_SESSION['day_progress']['completed_tasks']; ?>;
            let totalTasks = 0;
            
            const focusTimeInput = document.getElementById('focusTime');
            const shortBreakInput = document.getElementById('shortBreak');
            const longBreakInput = document.getElementById('longBreak');
            
            const focusTime = parseInt(focusTimeInput.value) * 60;
            const shortBreakTime = parseInt(shortBreakInput.value) * 60;
            const longBreakTime = parseInt(longBreakInput.value) * 60;
            
            timeLeft = focusTime;
            updateTimerDisplay();
            createCycleDots();
            
            // Timer controls
            startBtn.addEventListener('click', startTimer);
            pauseBtn.addEventListener('click', pauseTimer);
            resetBtn.addEventListener('click', resetTimer);
            skipBtn.addEventListener('click', skipSession);
            
            focusTimeInput.addEventListener('change', updateTimerSettings);
            shortBreakInput.addEventListener('change', updateTimerSettings);
            longBreakInput.addEventListener('change', updateTimerSettings);
            
            // White noise and music functionality
            const audioPlayer = document.getElementById('audioPlayer');
            const audioElement = document.getElementById('audioElement');
            const playerTitle = document.getElementById('playerTitle');
            const volumeSlider = document.getElementById('volumeSlider');
            const volumeText = document.getElementById('volumeText');
            const closePlayer = document.getElementById('closePlayer');
            
            let currentSound = null;
            let currentSoundType = null;
            
            // Sound URLs (using free online sources)
            const soundUrls = {
                'rain': 'https://assets.mixkit.co/sfx/preview/mixkit-rain-loop-1249.mp3',
                'waves': 'https://assets.mixkit.co/sfx/preview/mixkit-ocean-waves-loop-1248.mp3',
                'forest': 'https://assets.mixkit.co/sfx/preview/mixkit-forest-ambience-573.mp3',
                'fireplace': 'https://assets.mixkit.co/sfx/preview/mixkit-crackling-fireplace-1385.mp3',
                'coffee': 'https://assets.mixkit.co/sfx/preview/mixkit-coffee-shop-ambience-480.mp3',
                'white': 'https://assets.mixkit.co/sfx/preview/mixkit-white-noise-ambience-983.mp3',
                'classical': 'https://cdn.pixabay.com/download/audio/2022/03/10/audio_37e26ff6a5.mp3?filename=relaxing-classical-music-110622.mp3',
                'lofi': 'https://cdn.pixabay.com/download/audio/2022/01/18/audio_1d5da2fa6b.mp3?filename=lofi-study-112191.mp3',
                'ambient': 'https://cdn.pixabay.com/download/audio/2021/11/25/audio_4d7bc337a8.mp3?filename=ambient-piano-amp-strings-10711.mp3',
                'instrumental': 'https://cdn.pixabay.com/download/audio/2022/03/15/audio_527b2c7a7c.mp3?filename=piano-moment-9835.mp3'
            };
            
            // Sound selection
            document.querySelectorAll('.sound-card').forEach(card => {
                card.addEventListener('click', function() {
                    const soundId = this.dataset.sound;
                    const soundType = this.dataset.type;
                    
                    // Update active state
                    document.querySelectorAll('.sound-card').forEach(c => c.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Play sound
                    playSound(soundId, soundType);
                });
            });
            
            // Volume control
            volumeSlider.addEventListener('input', function() {
                const volume = this.value;
                audioElement.volume = volume;
                volumeText.textContent = `${Math.round(volume * 100)}%`;
            });
            
            // Close player
            closePlayer.addEventListener('click', function() {
                audioPlayer.classList.remove('active');
                audioElement.pause();
                document.querySelectorAll('.sound-card').forEach(c => c.classList.remove('active'));
                currentSound = null;
            });
            
            // Task management
            const taskInput = document.getElementById('taskInput');
            const addTaskBtn = document.getElementById('addTaskBtn');
            const taskList = document.getElementById('taskList');
            
            addTaskBtn.addEventListener('click', addTask);
            taskInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') addTask();
            });
            
            // Load saved tasks from localStorage
            loadTasks();
            
            // Timer functions
            function startTimer() {
                if (!isRunning) {
                    isRunning = true;
                    startBtn.disabled = true;
                    pauseBtn.disabled = false;
                    
                    timer = setInterval(() => {
                        timeLeft--;
                        updateTimerDisplay();
                        updateProgressBar();
                        
                        if (timeLeft <= 0) {
                            clearInterval(timer);
                            isRunning = false;
                            sessionComplete();
                        }
                    }, 1000);
                }
            }
            
            function pauseTimer() {
                if (isRunning) {
                    clearInterval(timer);
                    isRunning = false;
                    startBtn.disabled = false;
                    pauseBtn.disabled = true;
                }
            }
            
            function resetTimer() {
                clearInterval(timer);
                isRunning = false;
                isFocusTime = true;
                currentCycle = 0;
                timeLeft = parseInt(focusTimeInput.value) * 60;
                timerState.textContent = "Focus Session";
                updateTimerDisplay();
                updateProgressBar();
                startBtn.disabled = false;
                pauseBtn.disabled = true;
                updateCycleDots();
            }
            
            function skipSession() {
                clearInterval(timer);
                isRunning = false;
                sessionComplete();
            }
            
            function sessionComplete() {
                if (isFocusTime) {
                    completedPomodoros++;
                    totalFocusTime += parseInt(focusTimeInput.value);
                    updateStats();
                    
                    if (currentCycle < totalCycles - 1) {
                        currentCycle++;
                        isFocusTime = false;
                        timeLeft = parseInt(shortBreakInput.value) * 60;
                        timerState.textContent = "Short Break";
                        showNotification("Time for a short break! 🎉");
                    } else {
                        currentCycle = 0;
                        isFocusTime = false;
                        timeLeft = parseInt(longBreakInput.value) * 60;
                        timerState.textContent = "Long Break";
                        showNotification("Excellent work! Take a long break! 🏆");
                    }
                } else {
                    isFocusTime = true;
                    timeLeft = parseInt(focusTimeInput.value) * 60;
                    timerState.textContent = "Focus Session";
                    showNotification("Break's over! Time to focus! 🔥");
                }
                
                updateCycleDots();
                playCompletionSound();
                startBtn.disabled = false;
                pauseBtn.disabled = true;
                updateTimerDisplay();
                updateProgressBar();
                
                // Save stats to session via form submission
                saveStats();
            }
            
            function updateTimerDisplay() {
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                
                if (timeLeft <= 60 && isRunning) {
                    timerDisplay.style.animation = 'pulse 1s infinite';
                } else {
                    timerDisplay.style.animation = '';
                }
            }
            
            function updateProgressBar() {
                let totalTime;
                if (isFocusTime) {
                    totalTime = parseInt(focusTimeInput.value) * 60;
                } else if (currentCycle < totalCycles - 1) {
                    totalTime = parseInt(shortBreakInput.value) * 60;
                } else {
                    totalTime = parseInt(longBreakInput.value) * 60;
                }
                
                const progress = ((totalTime - timeLeft) / totalTime) * 100;
                progressFill.style.width = `${progress}%`;
            }
            
            function updateTimerSettings() {
                if (!isRunning) {
                    if (isFocusTime) {
                        timeLeft = parseInt(focusTimeInput.value) * 60;
                    } else {
                        if (currentCycle < totalCycles - 1) {
                            timeLeft = parseInt(shortBreakInput.value) * 60;
                        } else {
                            timeLeft = parseInt(longBreakInput.value) * 60;
                        }
                    }
                    updateTimerDisplay();
                    updateProgressBar();
                }
            }
            
            function createCycleDots() {
                cycleDots.innerHTML = '';
                for (let i = 0; i < totalCycles; i++) {
                    const dot = document.createElement('div');
                    dot.className = 'cycle-dot';
                    if (i === currentCycle && isFocusTime) {
                        dot.classList.add('active');
                    } else if (i === currentCycle && !isFocusTime) {
                        dot.classList.add('break');
                    }
                    cycleDots.appendChild(dot);
                }
            }
            
            function updateCycleDots() {
                const dots = document.querySelectorAll('.cycle-dot');
                dots.forEach((dot, index) => {
                    dot.classList.remove('active', 'break');
                    
                    if (index === currentCycle) {
                        if (isFocusTime) {
                            dot.classList.add('active');
                        } else {
                            dot.classList.add('break');
                        }
                    }
                });
            }
            
            // Sound functions
            function playSound(soundId, soundType) {
                if (currentSound === soundId) {
                    // Toggle play/pause
                    if (audioElement.paused) {
                        audioElement.play();
                    } else {
                        audioElement.pause();
                    }
                    return;
                }
                
                currentSound = soundId;
                currentSoundType = soundType;
                
                // Set audio source
                audioElement.src = soundUrls[soundId];
                
                // Set player title
                const soundName = document.querySelector(`[data-sound="${soundId}"] .sound-name`).textContent;
                playerTitle.textContent = `Now Playing: ${soundName}`;
                
                // Show player
                audioPlayer.classList.add('active');
                
                // Play audio
                audioElement.play();
                
                // Set initial volume
                audioElement.volume = volumeSlider.value;
            }
            
            function playCompletionSound() {
                // Create a simple notification sound
                try {
                    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                    const oscillator = audioContext.createOscillator();
                    const gainNode = audioContext.createGain();
                    
                    oscillator.connect(gainNode);
                    gainNode.connect(audioContext.destination);
                    
                    if (isFocusTime) {
                        // Focus session ended sound
                        oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
                        oscillator.frequency.setValueAtTime(600, audioContext.currentTime + 0.1);
                        oscillator.frequency.setValueAtTime(400, audioContext.currentTime + 0.2);
                    } else {
                        // Break ended sound
                        oscillator.frequency.setValueAtTime(400, audioContext.currentTime);
                        oscillator.frequency.setValueAtTime(600, audioContext.currentTime + 0.1);
                        oscillator.frequency.setValueAtTime(800, audioContext.currentTime + 0.2);
                    }
                    
                    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
                    
                    oscillator.start(audioContext.currentTime);
                    oscillator.stop(audioContext.currentTime + 0.5);
                } catch (e) {
                    console.log("Audio context not supported");
                }
            }
            
            // Task functions
            function addTask() {
                const taskText = taskInput.value.trim();
                if (taskText === '') return;
                
                const taskItem = document.createElement('div');
                taskItem.className = 'task-item';
                
                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.className = 'task-checkbox';
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        taskItem.classList.add('completed');
                        completedTasks++;
                        updateStats();
                        saveStats();
                    } else {
                        taskItem.classList.remove('completed');
                        completedTasks--;
                        updateStats();
                        saveStats();
                    }
                    saveTasks();
                });
                
                const taskTextEl = document.createElement('div');
                taskTextEl.className = 'task-text';
                taskTextEl.textContent = taskText;
                
                const taskActions = document.createElement('div');
                taskActions.className = 'task-actions';
                
                const deleteBtn = document.createElement('button');
                deleteBtn.innerHTML = '<i class="fas fa-trash"></i>';
                deleteBtn.addEventListener('click', function() {
                    if (!checkbox.checked) {
                        totalTasks--;
                    } else {
                        completedTasks--;
                    }
                    taskItem.remove();
                    updateStats();
                    saveTasks();
                    saveStats();
                });
                
                taskActions.appendChild(deleteBtn);
                
                taskItem.appendChild(checkbox);
                taskItem.appendChild(taskTextEl);
                taskItem.appendChild(taskActions);
                
                taskList.appendChild(taskItem);
                taskInput.value = '';
                totalTasks++;
                updateStats();
                saveTasks();
            }
            
            function loadTasks() {
                const savedTasks = localStorage.getItem('studyflow_tasks');
                if (savedTasks) {
                    const tasks = JSON.parse(savedTasks);
                    tasks.forEach(taskText => {
                        taskInput.value = taskText;
                        addTask();
                    });
                }
            }
            
            function saveTasks() {
                const tasks = [];
                document.querySelectorAll('.task-item .task-text').forEach(taskEl => {
                    tasks.push(taskEl.textContent);
                });
                localStorage.setItem('studyflow_tasks', JSON.stringify(tasks));
            }
            
            function updateStats() {
                totalFocusTimeEl.textContent = `${totalFocusTime}m`;
                completedPomodorosEl.textContent = completedPomodoros;
                completedTasksEl.textContent = completedTasks;
            }
            
            function saveStats() {
                // Create a hidden form and submit to update PHP session
                const form = document.createElement('form');
                form.method = 'POST';
                form.style.display = 'none';
                
                const focusTimeInput = document.createElement('input');
                focusTimeInput.type = 'hidden';
                focusTimeInput.name = 'focus_time';
                focusTimeInput.value = totalFocusTime;
                
                const pomodorosInput = document.createElement('input');
                pomodorosInput.type = 'hidden';
                pomodorosInput.name = 'pomodoros';
                pomodorosInput.value = completedPomodoros;
                
                const tasksInput = document.createElement('input');
                tasksInput.type = 'hidden';
                tasksInput.name = 'tasks';
                tasksInput.value = completedTasks;
                
                const submitInput = document.createElement('input');
                submitInput.type = 'hidden';
                submitInput.name = 'update_stats';
                submitInput.value = '1';
                
                form.appendChild(focusTimeInput);
                form.appendChild(pomodorosInput);
                form.appendChild(tasksInput);
                form.appendChild(submitInput);
                
                document.body.appendChild(form);
                form.submit();
            }
            
            function showNotification(message) {
                // Check if browser supports notifications
                if ("Notification" in window && Notification.permission === "granted") {
                    new Notification("StudyFlow Pro", {
                        body: message,
                        icon: "https://cdn-icons-png.flaticon.com/512/3208/3208720.png"
                    });
                } else if ("Notification" in window && Notification.permission === "default") {
                    Notification.requestPermission().then(permission => {
                        if (permission === "granted") {
                            new Notification("StudyFlow Pro", {
                                body: message,
                                icon: "https://cdn-icons-png.flaticon.com/512/3208/3208720.png"
                            });
                        }
                    });
                }
                
                // Also show a simple alert as fallback
                if (!("Notification" in window)) {
                    alert(message);
                }
            }
            
            // Initialize with some sample tasks if empty
            if (totalTasks === 0) {
                const sampleTasks = [
                    "Review Calculus Chapter 5",
                    "Read Biology textbook pages 120-150",
                    "Practice French vocabulary",
                    "Complete Chemistry problem set",
                    "Write History essay outline",
                    "Solve Physics practice problems"
                ];
                
                sampleTasks.forEach(task => {
                    taskInput.value = task;
                    addTask();
                });
            }
            
            updateStats();
            updateProgressBar();
        });
    </script>
</body>
</html>