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
<body>
<header class="header" style="margin-bottom: 4rem;">
  <h1 class="main-title" style="text-align: center;">
    <img class="k1-icon main-title__icon" src="favicon.ico">
    KIBERone Result
  </h1>
  <h3 style="text-align: center;">Сервис для загрузки/просмотра результатов работы ученика</h3>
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
</body>
</html>