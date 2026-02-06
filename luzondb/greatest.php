<?php
include "db.php";
$sql = "SELECT score, age, GREATEST(score,age) AS result FROM mytbl";
$result = $conn->query($sql);
?>
<!DOCTYPE html><html><head><title>GREATEST Output</title>
<style>table{border-collapse:collapse;width:70%}th,td{border:1px solid #000;padding:8px}th{background:#eee}</style>
</head><body>
<h2>GREATEST() Output</h2>
<table>
<tr><th>Score</th><th>Age</th><th>Result</th></tr>
<?php
if($result && $result->num_rows>0){
 while($row=$result->fetch_assoc()){
  echo "<tr><td>{$row['score']}</td><td>{$row['age']}</td><td>{$row['result']}</td></tr>";
 }
}else echo "<tr><td colspan='3'>No data found</td></tr>";
?>
</table><br><a href="index.php">⬅ Back to Index</a>
</body></html>
