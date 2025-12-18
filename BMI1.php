<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ผลการคำนวณ BMI</title>
</head>
<body>

<h2>ผลการคำนวณ</h2>

<?php
$name   = $_POST["name"];
$birth  = $_POST["birth"];
$weight = $_POST["weight"];
$height_cm = $_POST["height"];
$height_m = $height_cm / 100;

// คำนวณอายุ
$birthDate = new DateTime($birth);
$today = new DateTime();
$age = $today->diff($birthDate);

// คำนวณ BMI
$bmi = $weight / ($height_m * $height_m);

// แปลผล BMI
if ($bmi < 18.5) {
    $result = "น้ำหนักน้อย / ผอม";
} elseif ($bmi < 23) {
    $result = "ปกติ";
} elseif ($bmi < 25) {
    $result = "ท้วม";
} elseif ($bmi < 30) {
    $result = "อ้วน";
} else {
    $result = "อ้วนมาก";
}
?>

ชื่อ - สกุล : <?= $name ?><br>
วันเกิด : <?= $birth ?><br>
อายุ : <?= $age->y ?> ปี <?= $age->m ?> เดือน<br>
น้ำหนัก : <?= $weight ?> กก.<br>
ส่วนสูง : <?= $height_cm ?> ซม.<br>
ค่า BMI : <?= number_format($bmi, 2) ?><br>
ผล BMI : <b><?= $result ?></b><br><br>

<a href="BMI.php">ย้อนกลับ</a>

</body>
</html>
