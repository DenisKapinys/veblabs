<?php
session_start();

if (isset($_POST['reset'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (!isset($_SESSION['board'])) {
    $_SESSION['board'] = array_fill(0, 9, '');
    $_SESSION['turn'] = 'X';
    $_SESSION['winner'] = null;
}

$win_combinations = [
    [0, 1, 2], [3, 4, 5], [6, 7, 8],
    [0, 3, 6], [1, 4, 7], [2, 5, 8],
    [0, 4, 8], [2, 4, 6]
];

if (isset($_POST['cell']) && $_SESSION['winner'] === null) {
    $cell = (int)$_POST['cell'];
    
    if ($_SESSION['board'][$cell] === '') {
        $_SESSION['board'][$cell] = $_SESSION['turn'];

        $winner_found = false;
        foreach ($win_combinations as $combo) {
            if ($_SESSION['board'][$combo[0]] !== '' &&
                $_SESSION['board'][$combo[0]] === $_SESSION['board'][$combo[1]] &&
                $_SESSION['board'][$combo[1]] === $_SESSION['board'][$combo[2]]) {
                
                $_SESSION['winner'] = $_SESSION['turn'];
                $winner_found = true;
                break;
            }
        }

        if (!$winner_found && !in_array('', $_SESSION['board'])) {
            $_SESSION['winner'] = 'Draw';
        }

        if ($_SESSION['winner'] === null) {
            $_SESSION['turn'] = ($_SESSION['turn'] === 'X') ? 'O' : 'X';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Хрестики-Нолики</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #6e0dec;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 50px;
        }
        h2 { color: #333; }
        .status {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .board {
            display: grid;
            grid-template-columns: repeat(3, 100px);
            gap: 5px;
            background-color: #34495e;
            padding: 5px;
            border-radius: 10px;
        }
        .cell {
            width: 100px;
            height: 100px;
            background-color: white;
            border: none;
            font-size: 48px;
            font-weight: bold;
            color: #2c3e50;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .cell:hover:not([disabled]) {
            background-color: #ecf0f1;
        }
        .cell[disabled] {
            cursor: not-allowed;
            color: #e74c3c;
        }
        .reset-btn {
            margin-top: 25px;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .reset-btn:hover { background-color: #2ecc71; }
    </style>
</head>
<body>

    <h2>Гра Хрестики-Нолики</h2>

    <div class="status">
        <?php if ($_SESSION['winner']): ?>
            <?php if ($_SESSION['winner'] === 'Draw'): ?>
                <span style="color: #f39c12;">Нічия!</span>
            <?php else: ?>
                <span style="color: #27ae60;">Переможець: <?php echo $_SESSION['winner']; ?>!</span>
            <?php endif; ?>
        <?php else: ?>
            Хід: <?php echo $_SESSION['turn']; ?>
        <?php endif; ?>
    </div>

    <form method="post">
        <div class="board">
            <?php for ($i = 0; $i < 9; $i++): ?>
                <button type="submit" name="cell" value="<?php echo $i; ?>" class="cell"
                    <?php echo ($_SESSION['board'][$i] !== '' || $_SESSION['winner']) ? 'disabled' : ''; ?>>
                    <?php echo $_SESSION['board'][$i]; ?>
                </button>
            <?php endfor; ?>
        </div>
        <button type="submit" name="reset" class="reset-btn">Почати заново</button>
    </form>

</body>
</html>