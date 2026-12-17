<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  foreach ($_POST as $key => $value) {
    echo "<b>$key</b>: $value";
  }

  echo "<hr>";
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Authorization</title>

  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <section class="form-container">
    <h2>Авторизація</h2>
    <form action="" method="POST" onsubmit="return checkLogin()">
      <label>Пошта</label><br>
      <input type="email" name="user_email" placeholder="Пошта" required><br><br>

      <label>Пароль</label><br>
      <input type="password" name="user_password" placeholder="Пароль" required><br><br>

      <button type="submit">Авторизуватись</button>
    </form>
  </section>

  <script>
    window.onload = function () {
      const loadedEmail = localStorage.getItem('confirm_email');
      const loadedPass = localStorage.getItem('confirm_password');

      if (loadedEmail) {
        document.getElementsByName('user_email')[0].value = loadedEmail;
      }
      if (loadedPass) {
        document.getElementsByName('user_password')[0].value = loadedPass;
      }
    }

    function checkLogin() {
      const email = document.getElementsByName('user_email')[0].value;
      const pass = document.getElementsByName('user_password')[0].value;

      const savedEmail = localStorage.getItem('confirm_email');
      const savedPass = localStorage.getItem('confirm_password');

      if (email !== savedEmail || pass !== savedPass) {
        alert('Не співпадає!');
        return false;
      }

      alert('Авторизація успішна!');
      return true;
    }
  </script>
</body>

</html>
<!-- http://localhost/Lab5/authorization.php -->