<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.html");
  exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Личный кабинет</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    /* --- ДОПОЛНИТЕЛЬНЫЕ СТИЛИ ДЛЯ АККАУНТА --- */
    .account-section {
      margin-top: 60px;
      margin-bottom: 80px;
    }

    .account-profile {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 25px;
      background: #1b1b1b;
      padding: 25px;
      border-radius: 12px;
      margin-bottom: 40px;
    }

    .avatar-container {
      position: relative;
      width: 130px;
      height: 130px;
      border-radius: 50%;
      overflow: hidden;
      border: 3px solid #62e39e;
      flex-shrink: 0;
    }

    .avatar-container img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .avatar-upload {
      position: absolute;
      bottom: 0;
      width: 100%;
      background: rgba(0,0,0,0.6);
      text-align: center;
      font-size: 0.8rem;
      padding: 5px 0;
      cursor: pointer;
      color: #62e39e;
      display: none;
    }

    .avatar-container:hover .avatar-upload {
      display: block;
    }

    .profile-info label {
      display: block;
      margin-top: 10px;
      color: #aaa;
    }

    .profile-info input {
      width: 100%;
      padding: 8px;
      border-radius: 8px;
      border: 1px solid #333;
      background: #1b1b1b;
      color: #fff;
      margin-top: 4px;
    }

    .save-btn {
      background: #62e39e;
      color: #fff;
      border: none;
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: 600;
      margin-top: 15px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .save-btn:hover {
      background: #4fc488;
      transform: translateY(-2px);
    }

    .account-block {
      background: #1b1b1b;
      padding: 25px;
      border-radius: 12px;
      margin-bottom: 30px;
    }

    .course-item {
      background: #111;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 10px;
    }

    .account-actions {
      text-align: center;
      margin-top: 30px;
    }

    .account-actions .btn {
      margin: 5px;
    }
  </style>
</head>
<body>
  <!-- Хедер -->
  <header class="main-header">
    <div class="container nav-bar">
      <h1 class="logo">Edu<span>Platform</span></h1>
      <nav>
        <ul>
          <li><a href="financial_literacy_platform.html">Главная</a></li>
          <li><a href="about.html">О нас</a></li>
          <li><a href="test.html">Тест</a></li>
          <li><a href="account.html" class="active">Личный кабинет</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Контент -->
  <main class="container account-section">
    <h2>Личный кабинет</h2>

    <!-- ПРОФИЛЬ -->
    <section class="account-profile">
      <div class="avatar-container">
        <img id="avatar" src="https://i.pinimg.com/736x/b8/eb/6b/b8eb6b93fef8e9dfe13c9f4c8f8d5d40.jpg" alt="Аватар">
        <label class="avatar-upload" for="avatarUpload">Изменить</label>
        <input type="file" id="avatarUpload" accept="image/*" style="display:none">
      </div>

      <div class="profile-info">
        <label>Имя:</label>
        <input type="text" id="firstName" placeholder="Введите имя">

        <label>Фамилия:</label>
        <input type="text" id="lastName" placeholder="Введите фамилию">

        <label>Email:</label>
        <input type="email" id="email" placeholder="Введите email">

        <button class="save-btn" id="saveProfile">Сохранить</button>
      </div>
    </section>

    <h1>Добро пожаловать, <?= htmlspecialchars($_SESSION['firstName']) ?> <?= htmlspecialchars($_SESSION['lastName']) ?>!</h1>
  <p>Ваш email: <?= htmlspecialchars($_SESSION['email']) ?></p>
  <a href="logout.php" class="btn">Выйти</a>

   <!-- РЕЗУЛЬТАТЫ ТЕСТА -->
<section class="account-block" id="test-result-section">
  <h3><i class="fa-solid fa-chart-simple"></i> Результаты теста</h3>
  <p>Ваш уровень финансовой грамотности: <strong id="test-score">0%</strong></p>
  <div class="progress-bar" style="background:#333; border-radius:8px; overflow:hidden; height:15px;">
    <div class="progress-fill" id="test-progress" style="width: 0%; height:100%; background:#62e39e; transition:width 0.6s ease;"></div>
  </div>
  <p class="result-comment" id="result-comment">Пройдите тест, чтобы увидеть результат.</p>
</section>

<section class="account-section">
  <h2>Ваш прогресс</h2>
  <div id="testResultBox" class="result-box"></div>
</section>
    <!-- ПРОЙДЕННЫЕ КУРСЫ -->
    <section class="account-block">
      <h3><i class="fa-solid fa-graduation-cap"></i> Пройденные курсы</h3>
      <div class="completed-courses" id="course-list">
        <p>Вы ещё не начали обучение.</p>
      </div>
    </section>

    <!-- КНОПКИ -->
    <div class="account-actions">
      <a href="test.html" class="btn">Пройти тест заново</a>
      <a href="financial_literacy_platform.html#courses" class="btn">Продолжить обучение</a>
    </div>
  </main>

  <!-- Футер -->
  <footer class="footer">
    <p>&copy; 2025 Образовательная Платформа. Все права защищены.</p>
  </footer>

 <script>
document.addEventListener("DOMContentLoaded", () => {
  const avatar = document.getElementById("avatar");
  const avatarUpload = document.getElementById("avatarUpload");
  const firstName = document.getElementById("firstName");
  const lastName = document.getElementById("lastName");
  const email = document.getElementById("email");
  const saveBtn = document.getElementById("saveProfile");

  // === ЗАГРУЗКА ПРОФИЛЯ ===
  if (localStorage.getItem("avatar")) avatar.src = localStorage.getItem("avatar");
  firstName.value = localStorage.getItem("firstName") || "";
  lastName.value = localStorage.getItem("lastName") || "";
  email.value = localStorage.getItem("email") || "";

  saveBtn.addEventListener("click", () => {
    localStorage.setItem("firstName", firstName.value);
    localStorage.setItem("lastName", lastName.value);
    localStorage.setItem("email", email.value);
    alert("Данные профиля сохранены ✅");
  });

  avatarUpload.addEventListener("change", e => {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = () => {
        avatar.src = reader.result;
        localStorage.setItem("avatar", reader.result);
      };
      reader.readAsDataURL(file);
    }
  });

  // === РЕЗУЛЬТАТЫ ТЕСТА ===
  const resultData = JSON.parse(localStorage.getItem("financialTestResult"));
  const testScore = document.getElementById("test-score");
  const testProgress = document.getElementById("test-progress");
  const resultComment = document.getElementById("result-comment");
  const testResultBox = document.getElementById("testResultBox");

  if (resultData) {
    const percent = resultData.percentage || 0;
    const level = resultData.level || "Не определён";
    const date = resultData.date || "Неизвестно";
    const image = resultData.image || "";

    // обновляем данные
    testScore.textContent = `${percent}%`;
    testProgress.style.width = percent + "%";

    // комментарии по уровню
    let comment = "";
    if (percent < 40) {
      comment = "Ваш уровень низкий 😟. Рекомендуем изучить основы финансов.";
      testProgress.style.background = "#e36262";
    } else if (percent < 70) {
      comment = "Средний уровень 👍. Есть куда расти!";
      testProgress.style.background = "#f1c04e";
    } else {
      comment = "Отличный результат! 💪 Вы финансово грамотны.";
      testProgress.style.background = "#62e39e";
    }
    resultComment.textContent = comment;

    // подробный блок
    testResultBox.innerHTML = `
      <h3>📊 Результат теста:</h3>
      <p><strong>Процент:</strong> ${percent}%</p>
      <p><strong>Уровень:</strong> ${level}</p>
      <p><strong>Дата прохождения:</strong> ${date}</p>
      ${image ? `<img src="${image}" alt="${level}" style="max-width:150px; border-radius:10px; margin-top:10px;">` : ""}
    `;
  } else {
    // если тест не проходили
    testScore.textContent = "0%";
    testProgress.style.width = "0%";
    resultComment.textContent = "Пройдите тест, чтобы увидеть результат.";
    testResultBox.innerHTML = `
      <p style="color:#ccc;">Вы ещё не проходили тест. <a href="test.html" style="color:#62e39e;">Пройти сейчас</a></p>
    `;
  }

  // === ПРОЙДЕННЫЕ КУРСЫ ===
  const courseList = document.getElementById("course-list");
  const courses = JSON.parse(localStorage.getItem("completedCourses")) || [];
  if (courses.length > 0) {
    courseList.innerHTML = "";
    courses.forEach(course => {
      const div = document.createElement("div");
      div.classList.add("course-item");
      div.innerHTML = `
        <h4>${course.title}</h4>
        <div class="progress-bar">
          <div class="progress-fill" style="width: ${course.progress}%;"></div>
        </div>
        <p>Статус: <span class="status">${course.progress === 100 ? "Пройден ✅" : "В процессе ⏳"}</span></p>
      `;
      courseList.appendChild(div);
    });
  }
});
</script>

</body>
</html>
