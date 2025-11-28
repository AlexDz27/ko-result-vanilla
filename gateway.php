<?php

session_start();

$nameSurname = $_POST['nameSurname'];
if ($nameSurname !== 'Андреянцева Маргарита' && $nameSurname !== 'Барабанов Антон') {
  $_SESSION['form_err'] = 'Ошибка: такого ученика не существует. Может быть, Вы ошиблись в написании – правильный формат: <b>Иванов Алексей</b>';
  $_SESSION['form_input'] = $nameSurname;
  header('Location: /');  // TODO: here should put some other location due to hosting
  exit;
}

$_SESSION['nameSurname'] = $nameSurname;
header('Location: /student-works.php');  // TODO: here should put some other location due to hosting
