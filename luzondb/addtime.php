<?php
include "db.php";
$sql = "SELECT t, ADDTIME(t, '02:15:00') AS result FROM datetbl";
$result = $conn->query($sql);
?>
<!DOCTYPE html><html><head><title>ADDTIME Output</title>
<style>table{border-collapse:collapse;width:60%}th,td{border:1px solid #000;padding:8px}th{background:#eee}</style>
</head><body>
<h2>ADDTIME() Output</h2>
<table>
<tr><th>Time</th><th>Result</th></tr>
<?php
if($result && $result->num_rows>0){
 while($row=$result->fetch_assoc()){
  echo "<tr><td>{$row['t']}</td><td>{$row['result']}</td></tr>";
 }
}else echo "<tr><td colspan='2'>No data found</td></tr>";
?>
</table><br><a href="index.php">⬅ Back to Index</a>
</body></html>
