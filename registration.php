<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<h2>Клієнт успішно зареєструвався</h2><br>Дані клієнта:<br><br>";

    foreach ($_POST as $key => $value) {
        echo "<b>$key</b>: $value <br>";
    }

    echo "<hr>";
}
?>
<!DOCTYPE html>
<html lang="uk">

<head>
    <title>Registration Page</title>

    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <!-- 2, 3, 4 -->
    <div class="styles-controls" style="text-align: center; margin: 20px;">
        <h2>Налаштування вигляду</h2>
        <button type="button" onclick="changeBackground('#f5f8ff')">Світла тема</button>
        <button type="button" onclick="changeBackground('#4e4e4e')">Темна тема</button>
        <button type="button" onclick="changeFontSize('18px')">Великий шрифт</button>
        <button type="button" onclick="changeFontSize('15px')">Нормальний шрифт</button><br><br>

        <label>Введіть посилання на картинку</label><br>
        <input type="text" id="img_url" placeholder="https://">
        <button type="submit" onclick="changeImage()">Змінити фото</button>
    </div>

    <div id="myModal" class="modal">
        <div class="modal-content" style="text-align: center; margin: 20px;">
            <p id="modal-text">Повідомлення</p>
            <button type="button" onclick="closeModal()">Зрозуміло</button>
        </div>
    </div>

    <div class="form-container">
        <h2>Реєстрація</h2>

        <form action="" method="POST">
            <label>Ім'я та Прізвище</label><br>
            <input type="text" name="user_name" placeholder="Введіть ваш ім'я" required><br><br>

            <label>Пошта</label><br>
            <input type="email" name="user_email" placeholder="Введіть вашу пошту" required><br><br>

            <label>Пароль</label><br>
            <input type="password" name="user_pass" placeholder="Введіть ваш пароль" minlength="8" required><br><br>

            <label>Підтвердіть пароль</label><br>
            <input type="password" name="confirm_pass" placeholder="Повторіть пароль" required><br><br>

            <label>Номер телефону</label><br>
            <input type="tel" name="user_phone" placeholder="Введіть ваш номер телефону" required><br><br>

            <label>Ваша роль</label><br>
            <select name="user_role" placeholder="Роль..." required>
                <option value="visitor">Відвідувач</option>
                <option value="author">Автор</option>
                <option value="buyer">Покупець</option>
                <option value="admin">Адміністратор</option>
            </select><br><br>

            <button type="button" onclick="handleRegistration()">Зареєструватися</button>
            <button onclick="clearForm()">Скасувати</button>
        </form>
    </div>

    <script>
        const nameInput = document.getElementsByName('user_name')[0];
        const emailInput = document.getElementsByName('user_email')[0];

        nameInput.oninput = function () {
            localStorage.setItem('temp_name', this.value);
        };

        emailInput.oninput = function () {
            localStorage.setItem('temp_email', this.value);
        };

        function handleRegistration() {
            const name = document.getElementsByName('user_name')[0].value;
            const email = document.getElementsByName('user_email')[0].value;
            const pass = document.getElementsByName('user_pass')[0].value;
            const confirmPass = document.getElementsByName('confirm_pass')[0].value;

            // 1.2, 1.4
            if (!name || !email || !pass) {
                showModal('Заповніть усі поля!');
                return;
            }

            if (pass !== confirmPass) {
                showModal('Паролі не співпадають!');
                return;
            }

            // 1.3
            if (/\d/.test(name)) {
                showModal("Ім'я не повинно містити цифр!");
                return;
            }

            //1.5
            localStorage.setItem('confirm_email', email);
            localStorage.setItem('confirm_password', pass);
            localStorage.removeItem('temp_name');

            showModal('Дані збережено!');
            setTimeout(() => { document.querySelector('form').submit(); }, 2000);
        }

        // 1.7
        function clearForm() {
            if (confirm('Ви впевнені, що хочете очистити форму?')) {
                localStorage.clear();
                document.querySelector('form').reset();
                showModal('Форму очищено!');
            }
        }

        //1.6
        window.onload = function () {
            if (localStorage.getItem('temp_name')) {
                document.getElementsByName('user_name')[0].value = localStorage.getItem('temp_name');
            }
            if (localStorage.getItem('temp_email')) {
                document.getElementsByName('user_email')[0].value = localStorage.getItem('temp_email');
            }

            closeModal();
        }

        // 1
        window.addEventListener('load', function () {
            if (!sessionStorage.getItem('session_start')) {
                sessionStorage.setItem('session_start', new Date().toLocaleString());
            }
            console.log("Сесія розпочата: " + sessionStorage.getItem('session_start'));
        });

        // 2, 3, 4
        function changeBackground(color) {
            document.body.style.backgroundColor = color;

            if (color === '#f5f8ff') {
                document.body.style.color = 'black';
            } else {
                document.body.style.color = 'white';
            }
        }

        function changeFontSize(size) {
            document.body.style.fontSize = size;
        }

        function changeImage() {
            const url = document.getElementById('img_url').value;
            if (url) {
                document.body.style.backgroundImage = "url('" + url + "')";
                document.body.style.backgroundSize = "cover";
            }
        }

        function showModal(text) {
            document.getElementById('modal-text').innerText = text;
            document.getElementById('myModal').style.display = "block";
        }

        function closeModal() {
            document.getElementById('myModal').style.display = "none";
        }

        // 5
        const modal = document.querySelector('.modal-content');
        let isDragging = false;
        let offsetX, offsetY;

        modal.style.position = 'absolute';
        modal.style.cursor = 'pointer';

        modal.onmousedown = function (e) {
            isDragging = true;
            offsetX = e.clientX - modal.getBoundingClientRect().left;
            offsetY = e.clientY - modal.getBoundingClientRect().top;
        };

        document.onmousemove = function (e) {
            if (isDragging) {
                modal.style.left = (e.clientX - offsetX) + 'px';
                modal.style.top = (e.clientY - offsetY) + 'px';
                modal.style.margin = '0';
            }
        };

        document.onmouseup = function () {
            isDragging = false;
        };
    </script>
</body>

</html>
<!-- http://localhost/Lab5/registration.php -->
<!-- https://images.pexels.com/photos/736230/pexels-photo-736230.jpeg -->