<?php
session_start();
require_once 'config.php';

$articleId = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?");
$stmt->execute([$articleId]);

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$articleId]);
$article = $stmt->fetch();

if(!$article) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM comments WHERE article_id = ? ORDER BY created_at DESC");
$stmt->execute([$articleId]);
$comments = $stmt->fetchAll();

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    if(!isset($_SESSION['user_id'])) {
        header("Location: auth.php");
        exit;
    }
    
    $content = trim($_POST['content']);
    
    if(!empty($content)) {
        $stmt = $pdo->prepare("INSERT INTO comments (article_id, user_id, author, content) VALUES (?, ?, ?, ?)");
        $stmt->execute([$articleId, $_SESSION['user_id'], $_SESSION['username'], $content]);
        header("Location: article.php?id=" . $articleId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['title']); ?> - TecnoSfera</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .article-header {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .article-full-image {
            width: 100%;
            height: 400px;
            background-size: cover;
            background-position: center;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .article-body {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            line-height: 1.8;
            font-size: 16px;
        }
        .comments-section {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            margin-top: 30px;
        }
        .comment {
            border-bottom: 1px solid #eee;
            padding: 20px 0;
        }
        .comment:last-child {
            border-bottom: none;
        }
        .comment-author {
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 5px;
        }
        .comment-date {
            font-size: 13px;
            color: #999;
            margin-bottom: 10px;
        }
        .comment-form {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #eee;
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
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        .btn-submit {
            background: #e94560;
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: background 0.3s;
        }
        .btn-submit:hover {
            background: #d63850;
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
                <div class="article-header">
                    <span class="article-category"><?php echo htmlspecialchars($article['category']); ?></span>
                    <h1 style="font-size: 36px; margin: 15px 0 20px; color: #1a1a2e; line-height: 1.3;">
                        <?php echo htmlspecialchars($article['title']); ?>
                    </h1>
                    <div class="article-meta">
                        <span><?php echo date('d.m.Y H:i', strtotime($article['created_at'])); ?></span>
                        <span style="margin-left: 20px;"><?php echo $article['views']; ?> просмотров</span>
                    </div>
                </div>

                <div class="article-full-image" style="background-image: url('<?php echo htmlspecialchars($article['image']); ?>');"></div>

                <div class="article-body">
                    <?php echo nl2br(htmlspecialchars($article['content'])); ?>
                </div>

                <div class="comments-section">
                    <h2 style="font-size: 28px; margin-bottom: 30px; color: #1a1a2e;">
                        Комментарии (<?php echo count($comments); ?>)
                    </h2>

                    <?php if(count($comments) > 0): ?>
                        <?php foreach($comments as $comment): ?>
                        <div class="comment">
                            <div class="comment-author"><?php echo htmlspecialchars($comment['author']); ?></div>
                            <div class="comment-date"><?php echo date('d.m.Y H:i', strtotime($comment['created_at'])); ?></div>
                            <div><?php echo nl2br(htmlspecialchars($comment['content'])); ?></div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <form method="POST" class="comment-form">
                        <h3 style="font-size: 22px; margin-bottom: 20px; color: #1a1a2e;">Оставить комментарий</h3>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <div class="form-group">
                                <label>Комментарий</label>
                                <textarea name="content" required></textarea>
                            </div>
                            <button type="submit" name="comment" class="btn-submit">Отправить</button>
                        <?php else: ?>
                            <p style="color: #666;">Чтобы оставить комментарий, <a href="auth.php" style="color: #e94560;">войдите</a> или <a href="auth.php" style="color: #e94560;">зарегистрируйтесь</a></p>
                        <?php endif; ?>
                    </form>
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