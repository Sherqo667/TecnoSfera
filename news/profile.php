<?php
session_start();
require_once 'config.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM comments WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$commentsCount = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM forum_topics WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$topicsCount = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM forum_posts WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$postsCount = $stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль - TecnoSfera</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .profile-container {
            padding: 60px 0;
        }
        .profile-card {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .profile-header {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 2px solid #eee;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e94560, #f27121);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #fff;
            font-weight: 700;
        }
        .profile-info h1 {
            font-size: 32px;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
        .profile-info p {
            color: #666;
            font-size: 16px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }
        .stat-card {
            background: #f9f9f9;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
        }
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #e94560;
            margin-bottom: 10px;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        .profile-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        .btn-primary {
            background: #e94560;
            color: #fff;
        }
        .btn-primary:hover {
            background: #d63850;
        }
        .btn-secondary {
            background: #ddd;
            color: #333;
        }
        .btn-secondary:hover {
            background: #ccc;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo" onclick="location.href='index.php'">
                    <img src="images/atom.png" alt="TecnoSfera">
                    <span>TecnoSfera</span>
                </div>
                <nav>
                    <ul>
                        <li><a href="index.php">Главная</a></li>
                        <li><a href="category.php?cat=news">Новости</a></li>
                        <li><a href="category.php?cat=reviews">Обзоры</a></li>
                        <li><a href="category.php?cat=guides">Гайды</a></li>
                        <li><a href="category.php?cat=comparisons">Сравнения</a></li>
                        <li><a href="category.php?cat=trends">Тренды</a></li>
                        <li><a href="forum.php">Форум</a></li>
                        <li><a href="category.php?cat=selections">Подборки</a></li>
                        <li><a href="profile.php">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
                        <li><a href="logout.php">Выход</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="profile-container">
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                        </div>
                        <div class="profile-info">
                            <h1><?php echo htmlspecialchars($user['username']); ?></h1>
                            <p><?php echo htmlspecialchars($user['email']); ?></p>
                            <p style="font-size: 14px; margin-top: 5px;">Участник с <?php echo date('d.m.Y', strtotime($user['created_at'])); ?></p>
                        </div>
                    </div>

                    <h2 style="font-size: 24px; margin-bottom: 20px; color: #1a1a2e;">Статистика активности</h2>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $commentsCount; ?></div>
                            <div class="stat-label">Комментариев</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $topicsCount; ?></div>
                            <div class="stat-label">Тем на форуме</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $postsCount; ?></div>
                            <div class="stat-label">Сообщений</div>
                        </div>
                    </div>

                    <div class="profile-actions">
                        <a href="forum.php" class="btn btn-primary">Перейти на форум</a>
                        <a href="index.php" class="btn btn-secondary">На главную</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>TecnoSfera</h4>
                    <p>Современный информационный портал о технологиях</p>
                </div>
                <div class="footer-section">
                    <h4>Категории</h4>
                    <ul>
                        <li><a href="category.php?cat=news">Новости</a></li>
                        <li><a href="category.php?cat=reviews">Обзоры</a></li>
                        <li><a href="category.php?cat=guides">Гайды</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Информация</h4>
                    <ul>
                        <li><a href="about.php">О проекте</a></li>
                        <li><a href="contacts.php">Контакты</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 TecnoSfera. Все права защищены.</p>
            </div>
        </div>
    </footer>
</body>
</html>