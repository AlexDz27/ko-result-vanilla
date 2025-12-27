<?php

session_start();

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/main.css">
  <script src="assets/js/main.js" defer></script>
  <title>KIBERone Result</title>
</head>
<body class="body">
<header class="header" style="margin-bottom: 4rem;">
  <h1 class="main-title" style="text-align: center;">
    <img class="k1-icon main-title__icon" src="favicon.ico">
    KIBERone Result
  </h1>
  <h3 class="app__title__what-is-it">Сервис для загрузки/просмотра результатов работы ученика</h3>
</header>

<main class="main cont">
  <form action="gateway.php" method="POST" class="form">
    <p>Введите фамилию и имя ученика, чтобы получить доступ к его результатам:</p>
    <input name="nameSurname" required value="<?= @$_SESSION['form_input'] ?>" class="form-input" style="margin-bottom: 1.5rem;">
    <?php if (isset($_SESSION['form_err'])): ?>
      <p class="form-err"><?= $_SESSION['form_err'] ?></p>
      <?php unset($_SESSION['form_err']); unset($_SESSION['form_input']); ?>
    <?php endif ?>
    <button type="submit" class="form-btn">Войти</button>
  </form>
</main>

<footer class="footer">
  <section class="footer__help cont">
    <p class="hint" style="text-align: center;">
      Если у Вас возникли проблемы или вопросы, пишите на <a href="//t.me/rain_xxxx" target="_blank">этот Телеграм</a> – Алексей Владимирович (учитель)
    </p>
  </section>
</footer>
</body>
</html>