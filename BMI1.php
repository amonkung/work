<?php
// ฟังก์ชันคำนวณ BMI
function calcBMI($w, $h) {
    $h = $h / 100;
    return $w / ($h * $h);
}

// ฟังก์ชันแปลผล BMI
function bmiResult($bmi) {
    if ($bmi < 18.5) return ["น้ำหนักน้อย", "ควรเพิ่มอาหารและออกกำลังกายเพิ่มขึ้น"];
    if ($bmi < 23)   return ["ปกติ", "รักษาสุขภาพให้ดีต่อไป"];
    if ($bmi < 25)   return ["น้ำหนักเกิน", "ควรควบคุมอาหารและออกกำลังกาย"];
    if ($bmi < 30)   return ["อ้วนระดับ 1", "ควรเริ่มวางแผนลดน้ำหนัก"];
    return ["อ้วนระดับ 2", "ควรพบผู้เชี่ยวชาญเพื่อควบคุมน้ำหนัก"];
}

// ฟังก์ชันคำนวณอายุ
function calcAge($dob) {
    $d = new DateTime($dob);
    $t = new DateTime();
    $diff = $t->diff($d);
    return "{$diff->y} ปี {$diff->m} เดือน {$diff->d} วัน";
}

// รับค่าจากฟอร์ม
$name   = $_POST['fullname'];
$dob    = $_POST['dob'];
$w      = $_POST['weight'];
$h      = $_POST['height'];

$bmi = calcBMI($w, $h);
list($text, $advice) = bmiResult($bmi);
$age = calcAge($dob);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ผลลัพธ์ BMI</title>

<style>
    body {
        font-family: sans-serif;
        background: #fdf6e3;
        padding: 30px;
        display: flex;
        justify-content: center;
    }
    .box {
        background: #fff;
        padding: 20px;
        width: 380px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
    }
    .bmi-value {
        font-size: 18px;
        font-weight: bold;
        color: #e67e22;
    }
    .bmi-text {
        font-weight: bold;
        color: #c0392b;
    }
    .bmi-advice {
        font-weight: bold;
        color: #16a085;
    }
    button {
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        background: #3498db;
        color: #fff;
        cursor: pointer;
        margin-top: 15px;
    }
</style>
</head>

<body>

<div class="box">
    <h2>ผลลัพธ์ BMI</h2>

    <p>ชื่อ - สกุล : <?= htmlspecialchars($name) ?></p>
    <p>วันเกิด : <?= $dob ?></p>
    <p>อายุ : <?= $age ?></p>
    <p>น้ำหนัก : <?= $w ?> กก.</p>
    <p>ส่วนสูง : <?= $h ?> ซม.</p>

    <p class="bmi-value">ค่า BMI : <?= number_format($bmi, 2) ?></p>
    <p class="bmi-text">แปลผล : <?= $text ?></p>
    <p class="bmi-advice">คำแนะนำ : <?= $advice ?></p>

    <form action="form.php">
        <button type="submit">คำนวณใหม่</button>
    </form>
</div>

</body>
</html>
