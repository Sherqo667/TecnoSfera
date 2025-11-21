<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О проекте - TecnoSfera</title>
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
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <div class="page-banner">
        <div class="container">
            <h1>О проекте TecnoSfera</h1>
            <p>Ваш надёжный источник информации о технологиях</p>
        </div>
    </div>

    <main>
        <div class="container">
            <div class="content-section">
                <h2>Наша миссия</h2>
                <p>Мы — информационный сайт о технологиях, специализирующийся на обзорах современных устройств, подробных гайдах и аналитических материалах. Наша задача — предоставить читателям точную, структурированную и актуальную информацию о гаджетах, цифровых сервисах, программном обеспечении и технологических трендах.</p>
                
                <p>Мы тщательно тестируем устройства, изучаем технические особенности, сравниваем модели и анализируем реальные сценарии использования. Каждый обзор основан на объективных данных и практическом опыте, чтобы пользователи могли делать осознанный выбор и понимать, какие технологии действительно достойны внимания.</p>
                
                <p>Кроме обзоров, мы создаём полезные инструкции и гайды, которые помогают решать технические задачи, настраивать устройства, улучшать производительность и повышать цифровую грамотность. Мы также следим за глобальными инновациями, освещаем ключевые события индустрии и объясняем сложные процессы простым языком.</p>
                
                <p>Наш сайт — это ресурс для тех, кто хочет быть в курсе последних технологических тенденций, выбирать качественные устройства и использовать современные возможности максимально эффективно.</p>

                <div class="features-grid">
                    <div class="feature-box">
                        <div class="feature-icon">🔍</div>
                        <h3>Детальный анализ</h3>
                        <p>Глубокое изучение каждого устройства</p>
                    </div>
                    <div class="feature-box">
                        <div class="feature-icon">✓</div>
                        <h3>Объективность</h3>
                        <p>Честные выводы без предвзятости</p>
                    </div>
                    <div class="feature-box">
                        <div class="feature-icon">📊</div>
                        <h3>Данные и тесты</h3>
                        <p>Реальные измерения и бенчмарки</p>
                    </div>
                    <div class="feature-box">
                        <div class="feature-icon">🎯</div>
                        <h3>Практичность</h3>
                        <p>Фокус на реальном использовании</p>
                    </div>
                    <div class="feature-box">
                        <div class="feature-icon">📚</div>
                        <h3>Обучение</h3>
                        <p>Доступные инструкции и гайды</p>
                    </div>
                    <div class="feature-box">
                        <div class="feature-icon">🚀</div>
                        <h3>Актуальность</h3>
                        <p>Свежие новости индустрии</p>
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