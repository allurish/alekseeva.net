<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Калькулятор</title>
</head>
<body>
    <form action="operations.php" method="POST" style="width: 300px;">
        <div>
            <input class="nums" type="number" name="first" step="any"
            value="<?php echo isset($_SESSION['last_first']) ? 
            htmlspecialchars($_SESSION['last_first']) : ''; ?>">
            <input class="nums" type="number" name="second" step="any"
            value="<?php echo isset($_SESSION['last_second']) ? 
            htmlspecialchars($_SESSION['last_second']) : ''; ?>">
        </div>
        <div>
            <button type="submit" class="oper" name="add">+</button>
            <button type="submit" class="oper" name="sub">-</button>
        </div>
        <div>
            <button type="submit" class="oper" name="mul">*</button>
            <button type="submit" class="oper" name="div">/</button>
        </div>
        <div>
            <p>Результат: 
                <span id="result">
                    <?php 
                    if (isset($_SESSION['result'])) {
                        echo htmlspecialchars($_SESSION['result']);
                        unset($_SESSION['result']);
                    } else {
                        echo '___';
                    }
                    ?>
                </span>
            </p>
        </div>
    </form>
    
<?php 
if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
    echo '<div style="color: red; margin: 20px; padding: 10px; border: 1px solid red; background-color: #ffeeee;">';
    echo '<strong>Ошибки:</strong>';
    foreach ($_SESSION['errors'] as $error) {
        echo '<p style="margin: 5px 0;">• ' . htmlspecialchars($error) . '</p>';
    }
    echo '</div>';
    unset($_SESSION['errors']);
}
if (!isset($_SESSION['errors']) || empty($_SESSION['errors'])) {
    unset($_SESSION['last_first']);
    unset($_SESSION['last_second']);
}
?>    
</body>
</html>