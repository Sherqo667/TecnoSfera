<?php
session_start();
require_once 'config.php';

$categoryMap = [
    'news' => 'Новости технологий',
    'reviews' => 'Обзоры',
    'guides' => 'Гайды и инструкции',
    'comparisons' => 'Сравнения и рейтинги',
    'trends' => 'Технологии и тренды',
    'selections' => 'Подборки и рекомендации',
    'analytics' => 'Авторские статьи и аналитика'
];

$cat = isset($_GET['cat']) ? $_GET['cat'] : 'news';
$categoryName = isset($categoryMap[$cat]) ? $categoryMap[$cat] : 'Новости технологий';

$stmt = $pdo->prepare("SELECT * FROM articles WHERE category = ? ORDER BY created_at DESC");
$stmt->execute([$categoryName]);
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($categoryName); ?> - TecnoSfera</title>
    <link rel="stylesheet" href="css/style.css">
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
                <h1 style="font-size: 36px; margin-bottom: 40px; color: #1a1a2e;"><?php echo htmlspecialchars($categoryName); ?></h1>
                
                <?php if(count($articles) > 0): ?>
                <div class="articles-grid">
                    <?php foreach($articles as $article): ?>
                    <article class="article-card" onclick="location.href='article.php?id=<?php echo $article['id']; ?>'">
                        <div class="article-image" style="background-image: url('<?php echo htmlspecialchars($article['image']); ?>');"></div>
                        <div class="article-content">
                            <span class="article-category"><?php echo htmlspecialchars($article['category']); ?></span>
                            <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($article['content'], 0, 150)); ?>...</p>
                            <div class="article-meta">
                                <span><?php echo date('d.m.Y', strtotime($article['created_at'])); ?></span>
                                <span><?php echo $article['views']; ?> просмотров</span>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div style="text-align: center; padding: 60px 20px; background: #fff; border-radius: 8px;">
                    <p style="font-size: 18px; color: #666;">В этой категории пока нет статей</p>
                </div>
                <?php endif; ?>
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