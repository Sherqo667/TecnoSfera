<?php
session_start();
require_once 'config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_topic'])) {
    if(!isset($_SESSION['user_id'])) {
        header("Location: auth.php");
        exit;
    }
    
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $content = trim($_POST['content']);
    
    if(!empty($title) && !empty($category) && !empty($content)) {
        $stmt = $pdo->prepare("INSERT INTO forum_topics (title, user_id, author, category) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $_SESSION['user_id'], $_SESSION['username'], $category]);
        $topicId = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO forum_posts (topic_id, user_id, author, content) VALUES (?, ?, ?, ?)");
        $stmt->execute([$topicId, $_SESSION['user_id'], $_SESSION['username'], $content]);
        
        header("Location: forum.php");
        exit;
    }
}

$stmt = $pdo->query("SELECT * FROM forum_topics ORDER BY updated_at DESC");
$topics = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форум - TecnoSfera</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .forum-container {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
        }
        .create-topic-btn {
            background: #e94560;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 30px;
            transition: background 0.3s;
        }
        .create-topic-btn:hover {
            background: #d63850;
        }
        .topic-list {
            border-top: 2px solid #eee;
        }
        .topic-item {
            padding: 20px 0;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background 0.2s;
        }
        .topic-item:hover {
            background: #f9f9f9;
            padding-left: 10px;
            margin-left: -10px;
            margin-right: -10px;
            padding-right: 10px;
        }
        .topic-title {
            font-size: 18px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 8px;
        }
        .topic-meta {
            font-size: 13px;
            color: #666;
            display: flex;
            gap: 20px;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #1a1a2e;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        .btn-group {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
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
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <li><a href="profile.php">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
                            <li><a href="logout.php">Выход</a></li>
                        <?php else: ?>
                            <li><a href="auth.php">Вход</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div style="padding: 40px 0;">
                <div class="forum-container">
                    <h1 style="font-size: 36px; margin-bottom: 20px; color: #1a1a2e;">Форум сообщества</h1>
                    <p style="color: #666; margin-bottom: 30px;">Обсуждайте технологии, делитесь опытом и задавайте вопросы</p>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <button class="create-topic-btn" onclick="openModal()">Создать новую тему</button>
                    <?php else: ?>
                        <p style="margin-bottom: 30px;"><a href="auth.php" style="color: #e94560; text-decoration: none;">Войдите</a>, чтобы создавать темы</p>
                    <?php endif; ?>

                    <div class="topic-list">
                        <?php if(count($topics) > 0): ?>
                            <?php foreach($topics as $topic): ?>
                            <div class="topic-item" onclick="location.href='forum_topic.php?id=<?php echo $topic['id']; ?>'">
                                <div class="topic-title"><?php echo htmlspecialchars($topic['title']); ?></div>
                                <div class="topic-meta">
                                    <span>Автор: <?php echo htmlspecialchars($topic['author']); ?></span>
                                    <span>Категория: <?php echo htmlspecialchars($topic['category']); ?></span>
                                    <span>Ответов: <?php echo $topic['replies']; ?></span>
                                    <span>Просмотров: <?php echo $topic['views']; ?></span>
                                    <span><?php echo date('d.m.Y H:i', strtotime($topic['created_at'])); ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="text-align: center; padding: 40px; color: #666;">Пока нет тем для обсуждения. Создайте первую!</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="topicModal" class="modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 20px; color: #1a1a2e;">Создать новую тему</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Название темы</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>Категория</label>
                    <select name="category" required>
                        <option value="">Выберите категорию</option>
                        <option value="Новости">Новости</option>
                        <option value="Обсуждение">Обсуждение</option>
                        <option value="Вопросы">Вопросы</option>
                        <option value="Обзоры">Обзоры</option>
                        <option value="Советы">Советы</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Сообщение</label>
                    <textarea name="content" required></textarea>
                </div>
                <div class="btn-group">
                    <button type="submit" name="create_topic" class="btn btn-primary">Создать</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Отмена</button>
                </div>
            </form>
        </div>
    </div>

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

    <script>
        function openModal() {
            document.getElementById('topicModal').classList.add('active');
        }
        
        function closeModal() {
            document.getElementById('topicModal').classList.remove('active');
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('topicModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>