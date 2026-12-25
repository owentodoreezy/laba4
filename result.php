<?php
// текстовий файл, у якому зберігаються результати голосування
$filename = "votes.txt";
// варіанти відповіді
$languages = array("C++", "PHP", "Java");

// читання кількості голосів з файлу
function readVotes($filename)
{
    $fp = @fopen($filename, "r");
    if (!$fp) {
        return array(0, 0, 0); // файлу ще немає, голосів не було
    }
    $data = fread($fp, 100);
    fclose($fp);
    $votes = explode("|", $data);
    return array((int) $votes[0], (int) $votes[1], (int) $votes[2]);
}

// запис кількості голосів у файл
function writeVotes($filename, $votes)
{
    $fp = @fopen($filename, "w");
    if (!$fp) {
        return false;
    }
    fwrite($fp, implode("|", $votes));
    fclose($fp);
    return true;
}

$votes = readVotes($filename);

$lang = isset($_POST["lang"]) ? $_POST["lang"] : null;
if (is_string($lang) && isset($languages[$lang])) {
    $votes[$lang]++;
    if (!writeVotes($filename, $votes)) {
        die("Неможливо записати файл результатів.");
    }
    header("Location: result.php");
    exit;
}

$total = array_sum($votes);
$max = max($votes);
$winners = array();
foreach ($languages as $i => $name) {
    if ($votes[i] == $max) {
        $winners[] = $name;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <title>Результати голосування</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Результати голосування</h1>
    <table>
        <tr><th>Мова</th><th>Голоси</th><th>Відсоток</th></tr>
        <?php foreach ($languages as $i => $name): ?>
        <tr>
            <td><?php echo $name; ?></td>
            <td><?php echo $votes[$i]; ?></td>
            <?php $percent = $total ? round($votes[$i] * 100 / $total) : 0; ?>
            <td><?php echo $percent; ?>%</td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p>Усього голосів: <?php echo $total; ?></p>
    <?php if ($total > 0): ?>
        <p>переможець: <strong><?php echo implode(", ", $winners); ?><strong></p>
        <?php endif; ?>
    <p><a href="index.php">Повернутися до голосування</a></p>
</body>
</html>
