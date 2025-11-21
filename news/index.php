<?php
session_start();
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 12");
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TecnoSfera - Информационный портал о технологиях</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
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

    <section class="slider">
        <div class="slide active" style="background-image: url('images/avto.png');">
            <div class="slide-overlay">
                <div class="container">
                    <div class="slide-text">
                        <h1>Это современный информационный портал о технологиях, где публикуются объективные обзоры, полезные гайды и разборы новинок цифрового мира. Он помогает читателям быстро ориентироваться в IT-трендах и выбирать действительно полезные устройства и решения.</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="slide" style="background-image: url('images/zvezdolet.png');">
            <div class="slide-overlay">
                <div class="container">
                    <div class="slide-text">
                        <h1>Это современный информационный портал о технологиях, где публикуются объективные обзоры, полезные гайды и разборы новинок цифрового мира. Он помогает читателям быстро ориентироваться в IT-трендах и выбирать действительно полезные устройства и решения.</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="slide" style="background-image: url('images/laptop.png');">
            <div class="slide-overlay">
                <div class="container">
                    <div class="slide-text">
                        <h1>Это современный информационный портал о технологиях, где публикуются объективные обзоры, полезные гайды и разборы новинок цифрового мира. Он помогает читателям быстро ориентироваться в IT-трендах и выбирать действительно полезные устройства и решения.</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="slider-nav">
            <button class="prev" onclick="changeSlide(-1)">‹</button>
            <button class="next" onclick="changeSlide(1)">›</button>
        </div>
        <div class="slider-dots">
            <span class="dot active" onclick="currentSlide(0)"></span>
            <span class="dot" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
        </div>
    </section>

    <main>
        <div class="container">
            <section class="categories-grid">
                <div class="category-card" onclick="location.href='category.php?cat=news'">
                    <div class="category-icon">📰</div>
                    <h3>Новости технологий</h3>
                    <p>Актуальные новости из мира IT</p>
                </div>
                <div class="category-card" onclick="location.href='category.php?cat=reviews'">
                    <div class="category-icon">⭐</div>
                    <h3>Обзоры</h3>
                    <p>Детальные тесты устройств</p>
                </div>
                <div class="category-card" onclick="location.href='category.php?cat=guides'">
                    <div class="category-icon">📖</div>
                    <h3>Гайды и инструкции</h3>
                    <p>Пошаговые руководства</p>
                </div>
                <div class="category-card" onclick="location.href='category.php?cat=comparisons'">
                    <div class="category-icon">⚖️</div>
                    <h3>Сравнения и рейтинги</h3>
                    <p>Объективные сравнения</p>
                </div>
                <div class="category-card" onclick="location.href='category.php?cat=trends'">
                    <div class="category-icon">🚀</div>
                    <h3>Технологии и тренды</h3>
                    <p>Инновации и прогнозы</p>
                </div>
                <div class="category-card" onclick="location.href='forum.php'">
                    <div class="category-icon">💬</div>
                    <h3>Форум / Сообщество</h3>
                    <p>Обсуждения с экспертами</p>
                </div>
                <div class="category-card" onclick="location.href='category.php?cat=selections'">
                    <div class="category-icon">📋</div>
                    <h3>Подборки и рекомендации</h3>
                    <p>Лучшие решения для задач</p>
                </div>
                <div class="category-card" onclick="location.href='category.php?cat=analytics'">
                    <div class="category-icon">📊</div>
                    <h3>Авторские статьи и аналитика</h3>
                    <p>Глубокий анализ трендов</p>
                </div>
            </section>

            <section class="latest-articles">
                <h2>Последние публикации</h2>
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
            </section>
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

    <script src="js/script.js"></script>
</body>
</html>