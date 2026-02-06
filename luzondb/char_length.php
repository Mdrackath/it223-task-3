<?php
include "db.php";

$sql = "SELECT name, CHAR_LENGTH(name) AS char_length FROM mytbl";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>CHAR_LENGTH Function Output</title>
  <style>
    table { border-collapse: collapse; width: 50%; }
    th, td { border: 1px solid #000; padding: 8px; }
    th { background: #eee; }
  </style>
</head>
<body>

<h2>CHAR_LENGTH() Output</h2>

<table>
  <tr>
    <th>Name</th>
    <th>Character Length</th>
  </tr>

  <?php
  if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      echo "<tr>";
      echo "<td>{$row['name']}</td>";
      echo "<td>{$row['char_length']}</td>";
      echo "</tr>";
    }
  } else {
    echo "<tr><td colspan='2'>No data found</td></tr>";
  }
  ?>

</table>

<br>
<a href="index.php">⬅ Back to Index</a>

</body>
</html>
