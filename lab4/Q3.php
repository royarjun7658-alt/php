<!DOCTYPE html>
<html>
<head>
    <title>Personal Details</title>
    <!-- <style>
        table{
            border-collapse: collapse;
            width:50%;
        }
        th,td{
            border:1px solid black;
            padding:8px;
            text-align:center;
        }
        th{
            background:#ddd;
        }
    </style> -->
</head>
<body>

<?php
$people = array(
    array("Ram", 20, "Male"),
    array("Sita", 19, "Female"),
    array("Hari", 22, "Male"),
    array("Gita", 21, "Female")
);

echo "<table rules='all' cellpadding='10'>";
echo "<tr>
        <th>S.No.</th>
        <th>Name</th>
        <th>Age</th>
        <th>Gender</th>
      </tr>";

$sn = 1;

foreach($people as $person){
    echo "<tr>";
    echo "<td>".$sn."</td>";
    echo "<td>".$person[0]."</td>";
    echo "<td>".$person[1]."</td>";
    echo "<td>".$person[2]."</td>";
    echo "</tr>";
    $sn++;
}

echo "</table>";
?>

</body>
</html>