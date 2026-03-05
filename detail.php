<html>
<head>
<title>Display Selected Register</title>
</head>

<body>

<?php

if(isset($_GET["SubjectID"]))
{
$strSubjectID = $_GET["SubjectID"];
}

require "connect.php";

$sql = "SELECT * FROM register WHERE SubjectID = ?";
$params = array($strSubjectID);

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$result = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<table width="400" border="1">

<tr>
<th width="200">รหัสวิชา</th>
<td><?php echo $result["SubjectID"]; ?></td>
</tr>

<tr>
<th width="200">ชื่อวิชา</th>
<td><?php echo $result["SubjectName"]; ?></td>
</tr>

<tr>
<th width="200">หน่วยกิต</th>
<td><?php echo $result["Credit"]; ?></td>
</tr>

<tr>
<th width="200">ภาคการศึกษา</th>
<td><?php echo $result["Semester"]; ?></td>
</tr>

<tr>
<th width="200">ปีการศึกษา</th>
<td><?php echo $result["Year"]; ?></td>
</tr>

<tr>
<th width="200">เกรด</th>
<td><?php echo $result["Grade"]; ?></td>
</tr>

</table>

<?php
$conn = null;
?>

</body>
</html>