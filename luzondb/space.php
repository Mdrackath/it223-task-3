<?php
include "db.php";
$sql = "SELECT CONCAT('A',SPACE(5),'B') AS result";
$result = $conn->query($sql);
?>
<!DOCTYPE html><html><head><title>SPACE Output</title>
<style>table{border-collapse:collapse;width:40%}th,td{border:1px solid #000;padding:8px}th{background:#eee}</style>
</head><body>
<h2>SPACE() Output</h2>
<table>
<tr><th>Value</th><th>Result</th></tr>
<?php
if($result && $result->num_rows>0){
  $row=$result->fetch_assoc();
  echo "<tr><td>A + spaces + B</td><td>{$row['result']}</td></tr>";
}else echo "<tr><td colspan='2'>No data found</td></tr>";
?>
</table><br><a href="index.php">⬅ Back to Index</a>
</body></html>
