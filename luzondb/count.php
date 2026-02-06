<?php
include "db.php";
$sql = "SELECT COUNT(*) AS result FROM mytbl";
$result = $conn->query($sql);
?>
<!DOCTYPE html><html><head><title>COUNT Output</title>
<style>table{border-collapse:collapse;width:40%}th,td{border:1px solid #000;padding:8px}th{background:#eee}</style>
</head><body>
<h2>COUNT() Output</h2>
<table>
<tr><th>Result</th></tr>
<?php
if($result && $result->num_rows>0){
 $row=$result->fetch_assoc();
 echo "<tr><td>{$row['result']}</td></tr>";
}else echo "<tr><td>No data</td></tr>";
?>
</table><br><a href="index.php">⬅ Back to Index</a>
</body></html>
