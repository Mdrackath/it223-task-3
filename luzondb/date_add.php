<?php
include "db.php";
$sql = "SELECT d, DATE_ADD(d, INTERVAL 1 MONTH) AS result FROM datetbl";
$result = $conn->query($sql);
?>
<!DOCTYPE html><html><head><title>DATE_ADD Output</title>
<style>table{border-collapse:collapse;width:60%}th,td{border:1px solid #000;padding:8px}th{background:#eee}</style>
</head><body>
<h2>DATE_ADD() Output</h2>
<table>
<tr><th>Date</th><th>Result</th></tr>
<?php
if($result && $result->num_rows>0){
 while($row=$result->fetch_assoc()){
  echo "<tr><td>{$row['d']}</td><td>{$row['result']}</td></tr>";
 }
}else echo "<tr><td colspan='2'>No data found</td></tr>";
?>
</table><br><a href="index.php">⬅ Back to Index</a>
</body></html>
