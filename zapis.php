<?php
require __DIR__ . '/db.php';

$errors = [];
$success = false;
$values = [
    'full_name' => '',
    'phone' => '',
    'email' => '',
    'course' => ''
];
$courses = [
    'english' => 'Английский',
    'chinese' => 'Китайский',
    'italian' => 'Итальянский',
    'spanish' => 'Испанский'
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? '');
    }

    if (!preg_match('/^[А-Яа-яЁё ]{2,150}$/u', $values['full_name'])) {
        $errors['full_name'] = 'Введите ФИО кириллицей';
    }
    if (!preg_match('/^8 \d{3} \d{3} \d{2} \d{2}$/', $values['phone'])) {
        $errors['phone'] = 'Формат телефона: 8 986 543 00 00';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email';
    }
    if (!isset($courses[$values['course']])) {
        $errors['course'] = 'Выберите курс';
    }
    if (empty($_POST['agree'])) {
        $errors['agree'] = 'Подтвердите согласие на обработку данных';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO trial_lessons (full_name, phone, email, course, consent) VALUES (?, ?, ?, ?, 1)');
        $stmt->execute([$values['full_name'], $values['phone'], $values['email'], $values['course']]);
        $success = true;
        $values = array_fill_keys(array_keys($values), '');
    }
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Запись на бесплатный урок — Языковой портал</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex flex-column min-vh-100">
  <header class="container d-flex flex-wrap gap-3 justify-content-between align-items-center py-3">
    <a href="index.html"><img src="media/png-clipart-world-language-foreign-language-language-arts-abcd-logo-foreign-language.png" width="70" height="70" alt="Логотип"></a>
    <nav class="d-flex gap-4"><a href="index.html">О нас</a><a href="kursi.html">Курсы</a></nav>
    <a href="zapis.php" class="btn btn-success">Записаться</a>
  </header>
  <main class="container flex-grow-1 py-4">
    <div class="form-card mx-auto">
      <h1 class="h2 mb-4">Запись на бесплатный урок</h1>
      <?php if ($success): ?><div class="alert alert-success">Заявка отправлена. Мы свяжемся с вами.</div><?php endif; ?>
      <form method="post" id="trial-form" novalidate>
        <div class="mb-3">
          <label for="full_name" class="form-label">ФИО</label>
          <input id="full_name" name="full_name" class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>" value="<?= e($values['full_name']) ?>" placeholder="Иванов Иван Иванович" required>
          <div class="invalid-feedback" data-error="full_name"><?= e($errors['full_name'] ?? '') ?></div>
        </div>
        <div class="mb-3">
          <label for="phone" class="form-label">Телефон</label>
          <input id="phone" name="phone" type="tel" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" value="<?= e($values['phone']) ?>" placeholder="8 900 000 00 00" pattern="^8 \d{3} \d{3} \d{2} \d{2}" required>
          <div class="invalid-feedback" data-error="phone"><?= e($errors['phone'] ?? '') ?></div>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input id="email" name="email" type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= e($values['email']) ?>" placeholder="name@example.com" required>
          <div class="invalid-feedback" data-error="email"><?= e($errors['email'] ?? '') ?></div>
        </div>
        <div class="mb-3">
          <label for="course" class="form-label">Курс</label>
          <select id="course" name="course" class="form-select <?= isset($errors['course']) ? 'is-invalid' : '' ?>" required>
            <option value="">Выберите курс</option>
            <?php foreach ($courses as $key => $label): ?><option value="<?= e($key) ?>" <?= $values['course'] === $key ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
          </select>
          <div class="invalid-feedback" data-error="course"><?= e($errors['course'] ?? '') ?></div>
        </div>
        <div class="form-check mb-3">
          <input id="agree" name="agree" type="checkbox" class="form-check-input <?= isset($errors['agree']) ? 'is-invalid' : '' ?>" required>
          <label for="agree" class="form-check-label">Согласен на обработку персональных данных</label>
          <div class="invalid-feedback" data-error="agree"><?= e($errors['agree'] ?? '') ?></div>
        </div>
        <button class="btn btn-success w-100" type="submit">Записаться</button>
      </form>
    </div>
  </main>
  <footer class="row bg-secondary footer align-items-center mt-4">
    <div class="col text-center text-light">Пушкина 67</div>
    <div class="col text-center text-light">+7 (900) 000-00-00</div>
    <div class="col text-center text-light">Языковой центр</div>
  </footer>
</body>
<script>
  const trialForm = document.getElementById('trial-form')
  const trialRules = {
    full_name: [value => /^[А-Яа-яЁё ]{2,150}$/.test(value.trim()), 'Введите ФИО кириллицей'],
    phone: [value => /^8 \d{3} \d{3} \d{2} \d{2}$/.test(value.trim()), 'Формат телефона: 8 900 000 00 00'],
    email: [value => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim()), 'Введите корректный email'],
    course: [value => !!value, 'Выберите курс']
  }
  const setTrialError = (name, message) => {
    const field = trialForm.elements[name]
    field.classList.toggle('is-invalid', !!message)
    const feedback = trialForm.querySelector(`[data-error="${name}"]`)
    if (feedback) feedback.textContent = message
  }
  trialForm.addEventListener('submit', event => {
    let valid = true
    Object.entries(trialRules).forEach(([name, [check, message]]) => {
      const field = trialForm.elements[name]
      const error = check(field.value) ? '' : message
      setTrialError(name, error)
      if (error) valid = false
    })
    const agree = trialForm.elements.agree
    agree.classList.toggle('is-invalid', !agree.checked)
    const agreeFeedback = trialForm.querySelector('[data-error="agree"]')
    agreeFeedback.textContent = agree.checked ? '' : 'Подтвердите согласие на обработку данных'
    if (!agree.checked) valid = false
    if (!valid) event.preventDefault()
  })
  Object.keys(trialRules).forEach(name => {
    trialForm.elements[name].addEventListener('input', () => {
      const [check, message] = trialRules[name]
      setTrialError(name, check(trialForm.elements[name].value) ? '' : message)
    })
    trialForm.elements[name].addEventListener('change', () => {
      const [check, message] = trialRules[name]
      setTrialError(name, check(trialForm.elements[name].value) ? '' : message)
    })
  })
</script>
</html>
