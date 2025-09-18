<!DOCTYPE html>
<html>
<head>
  <title>Multiplication Table</title>
</head>
<body>
  <h2>Enter a number</h2>
  <form method="get">
    <input type="number" name="num" min="1">
    <button type="submit">Generate</button>
  </form>

<?php
if (isset($_GET["num"])) {
    $n = intval($_GET["num"]);
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>*</th>";
    for ($i = 1; $i <= $n; $i++) {
        echo "<th>$i</th>";
    }
    echo "</tr>";

    for ($i = 1; $i <= $n; $i++) {
        echo "<tr><th>$i</th>";
        for ($j = 1; $j <= $n; $j++) {
            echo "<td>" . ($i * $j) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
?>
</body>
</html>
