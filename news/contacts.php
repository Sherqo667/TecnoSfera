<?php
session_start();
require_once 'config.php';

$msgSent = false;
$errMsg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $nm = trim($_POST['name']);
    $eml = trim($_POST['email']);
    $subj = trim($_POST['subject']);
    $msg = trim($_POST['message']);
    
    if(!empty($nm) && !empty($eml) && !empty($subj) && !empty($msg)) {
        if(filter_var($eml, FILTER_VALIDATE_EMAIL)) {
            $stm = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stm->execute([$nm, $eml, $subj, $msg]);
            $msgSent = true;
        } else {
            $errMsg = 'Некорректный адрес электронной почты';
        }
    } else {
        $errMsg = 'Все поля обязательны для заполнения';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты - TecnoSfera</title>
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
            <h1>Свяжитесь с нами</h1>
            <p>Мы всегда рады вашим вопросам и предложениям</p>
        </div>
    </div>

    <main>
        <div class="container">
            <div class="contacts-wrapper">
                <div class="contact-info">
                    <h2>Контактная информация</h2>
                    
                    <div class="info-item">
                        <div class="info-icon">📧</div>
                        <div class="info-content">
                            <h3>Электронная почта</h3>
                            <p>info@tecnosfera.kg</p>
                            <p>support@tecnosfera.kg</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📱</div>
                        <div class="info-content">
                            <h3>Телефон</h3>
                            <p>+996 555 123 456</p>
                            <p>+996 777 987 654</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📍</div>
                        <div class="info-content">
                            <h3>Адрес</h3>
                            <p>г. Бишкек, Кыргызстан</p>
                            <p>ул. Технологическая, 15</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">🕒</div>
                        <div class="info-content">
                            <h3>График работы</h3>
                            <p>Пн-Пт: 09:00 - 18:00</p>
                            <p>Сб-Вс: Выходной</p>
                        </div>
                    </div>
                </div>

                <div class="contact-form">
                    <h2>Отправить сообщение</h2>
                    
                    <?php if($msgSent): ?>
                        <div class="success-msg">
                            Ваше сообщение успешно отправлено! Мы свяжемся с вами в ближайшее время.
                        </div>
                    <?php endif; ?>
                    
                    <?php if($errMsg): ?>
                        <div class="error-msg">
                            <?php echo htmlspecialchars($errMsg); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group">
                            <label>Ваше имя</label>
                            <input type="text" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>Электронная почта</label>
                            <input type="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label>Тема сообщения</label>
                            <input type="text" name="subject" required>
                        </div>
                        <div class="form-group">
                            <label>Сообщение</label>
                            <textarea name="message" required></textarea>
                        </div>
                        <button type="submit" name="send_message" class="btn-submit">Отправить сообщение</button>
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