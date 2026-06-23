<?php
require('database.php');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Error Logs</title>
</head>
<body>

<h2>Error Logs</h2>
<table width="100%" border="1" style="border-collapse:collapse;">
<thead>
<tr>
<th><strong>ID</strong></th>
<th><strong>Error Code</strong></th>
<th><strong>Error Message</strong></th>
<th><strong>Error Time</strong></th>
</tr>
</thead>
<tbody>
<?php

$sel_query="SELECT * FROM error_logs ORDER BY id ASC;";
$result = mysqli_query($con,$sel_query);
while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
<td align="center"><?php echo $row["id"]; ?></td>
<td align="center"><?php echo $row["error_code"]; ?></td>
<td align="center"><?php echo $row["error_message"]; ?></td>
<td align="center"><?php echo $row["error_time"]; ?></td>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</body>
</html>