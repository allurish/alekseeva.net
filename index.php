<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="style.css" rel="stylesheet">
    <title>Регистрация</title>
</head>
<body>
    <form method="POST" action="action.php">
        <div>
            <label>Имя</label>
            <input name="name" type="text" 
            value="<?php echo isset($_SESSION['old']['name']) ? 
            htmlspecialchars($_SESSION['old']['name']) : ''; ?>">
        </div>
        <div>
            <label>Email</label>
            <input name="email" type="email" placeholder="name@example.com"
            value="<?php echo isset($_SESSION['old']['email']) ? 
            htmlspecialchars($_SESSION['old']['email']) : ''; ?>">
        </div>
        <div>
            <label>Пароль</label>
            <input name="password" type="password">
        </div>
        <div>
            <label>Повторите пароль</label>
            <input name="confirm" type="password">
        </div>

        <div>
            <label>Пол</label>
            <select name="gender">
                <option value="none" <?php echo (isset($_SESSION['old']['gender']) 
                && $_SESSION['old']['gender'] == 'none') ? 
                'selected' : ''; ?>>Не указан</option>
                <option value="female" <?php echo (isset($_SESSION['old']['gender']) 
                && $_SESSION['old']['gender'] == 'female') ? 
                'selected' : ''; ?>>Женский</option>
                <option value="male" <?php echo (isset($_SESSION['old']['gender']) 
                && $_SESSION['old']['gender'] == 'male') ? 
                'selected' : ''; ?>>Мужской</option>
            </select>    
        </div>
        <button type="submit">Зарегистрироваться</button>
        <label class="cb">
            <input type="checkbox" name="agree"
            <?php echo isset($_SESSION['old']['agree']) ? 'checked' : '' ?>>Создавая учётную запись, вы соглашаетесь с нашими <a>Условиями конфиденциальности</a>
        </label>
    
    </form>
<?php 
if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
    echo '<div style="color: red; margin: 20px; padding: 10px; border: 1px solid red; background-color: #ffeeee;">';
    echo '<strong>Ошибки регистрации:</strong>';
    foreach ($_SESSION['errors'] as $error) {
        echo '<p style="margin: 5px 0;">• ' . htmlspecialchars($error) . '</p>';
    }
    echo '</div>';
    unset($_SESSION['errors']);
}

unset($_SESSION['old']); ?>
</body>
</html>
