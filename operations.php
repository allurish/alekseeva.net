<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    unset($_SESSION['errors']);
    
    $num1 = $_POST['first'] ?? '';
    $num2 = $_POST['second'] ?? '';
    $_SESSION['last_first'] = $num1;
    $_SESSION['last_second'] = $num2;
    
    if (isset($_POST['add'])) {
        $op = 'add';
    } elseif (isset($_POST['sub'])) {
        $op = 'sub';
    } elseif (isset($_POST['mul'])) {
        $op = 'mul';
    } elseif (isset($_POST['div'])) {
        $op = 'div';
    } else {
        $op = null;
    }
    
    $errors = [];
    
    if ($num1 === '' || $num2 === '') {
        $errors[] = 'Оба поля должны быть заполнены';
    } 
    
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: calculator.php');
        exit;
    }
    
    $num1 = (float)$num1;
    $num2 = (float)$num2;
    
    switch ($op) {
        case 'add':
            $_SESSION['result'] = $num1 + $num2;
            break;
        case 'sub':
            $_SESSION['result'] = $num1 - $num2;
            break;
        case 'mul':
            $_SESSION['result'] = $num1 * $num2;
            break;
        case 'div':
            if ($num2 == 0) {
                $_SESSION['errors'][] = 'Делить на ноль нельзя';
            } else {
                $_SESSION['result'] = $num1 / $num2;
            }
            break;
        default:
            $_SESSION['errors'][] = 'Не выбрана операция';
    }
    
    header('Location: calculator.php');
    exit;
    
} else {
    header('Location: calculator.php');
    exit;
}
?>