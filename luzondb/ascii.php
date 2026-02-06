<?php
include "db.php";

$sql = "SELECT name, ASCII(name) AS ascii_value FROM mytbl";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>ASCII Function Output</title>
  <style>
    table { border-collapse: collapse; width: 50%; }
    th, td { border: 1px solid #000; padding: 8px; text-align: left; }
    th { background: #eee; }
  </style>
</head>
<body>

<h2>ASCII() Function Output</h2>

<table>
  <tr>
    <th>Name</th>
    <th>ASCII Value</th>
  </tr>

  <?php
  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      echo "<tr>";
      echo "<td>".$row['name']."</td>";
      echo "<td>".$row['ascii_value']."</td>";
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
