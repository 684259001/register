<html>
<head>
<title>Select to See Detail</title>
</head>

<body>

<?php
require "connect.php";

$sql = "SELECT * FROM subject";

$stmt = $conn->prepare($sql);
$stmt->execute();
?>

<table width="800" border="1">

<tr>

<th width="120">
<div align="center">รหัสวิชา</div>
</th>

<th width="400">
<div align="center">ชื่อวิชา</div>
</th>

<th width="80">
<div align="center">หน่วยกิต</div>
</th>

</tr>

<?php
while($result = $stmt->fetch(PDO::FETCH_ASSOC))
{
?>

<tr>

<td>
<a href="detail.php?SubjectID=<?php echo $result["SubjectID"]; ?>">
<?php echo $result["SubjectID"]; ?>
</a>
</td>

<td><?php echo $result["SubjectName"]; ?></td>

<td><?php echo $result["Credit"]; ?></td>

</tr>

<?php
}
?>

</table>

<?php
$conn = null;
?>

</body>
</html>
