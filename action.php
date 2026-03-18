<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $agree = isset($_POST['agree']) ? true : false;
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Имя обязательно для заполнения';
    } elseif (strlen($name) < 2) {
        $errors[] = 'Имя должно содержать минимум 2 символа';
    }
    
    if (empty($email)) {
        $errors[] = 'Email обязателен для заполнения';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email';
    }
    
    if (empty($password)) {
        $errors[] = 'Пароль обязателен для заполнения';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Пароль должен содержать минимум 6 символов';
    }
    
    if ($password !== $confirm) {
        $errors[] = 'Пароли не совпадают';
    }
    
    if (empty($gender)) {
        $errors[] = 'Выберите пол';
    }
    
    if (!$agree) {
        $errors[] = 'Необходимо согласиться с условиями';
    }
    
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = [
            'name' => $name,
            'email' => $email,
            'gender' => $gender,
            'agree' => $agree,
        ];
        header('Location: index.php');
        exit;
    }

    $_SESSION = array();
    
    header('Location: calculator.php');
    exit;
    
} else {
    header('Location: index.php');
    exit;
}
?>