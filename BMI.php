<?php
// ถ้ากด Submit ให้ประมวลผล
$isSubmitted = isset($_POST["name"]);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>BMI Calculator</title>

    <style>
        body {
            font-family: "Prompt", sans-serif;
            background: #eef3ff;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 420px;
            margin: 60px auto;
            background: #ffffff;
            padding: 25px 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            color: #34495e;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        input[type="submit"],
        input[type="reset"],
        .back-btn {
            width: 48%;
            padding: 10px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: white;
            text-align: center;
            display: inline-block;
        }

        input[type="submit"] { background: #3498db; }
        input[type="reset"] { background: #e74c3c; }
        input[type="submit"]:hover { background: #2980b9; }
        input[type="reset"]:hover { background: #c0392b; }

        .result-box {
            width: 480px;
            margin: 60px auto;
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .info {
            font-size: 17px;
            line-height: 1.8;
            color: #34495e;
        }

        .highlight {
            font-weight: bold;
            color: #e67e22;
        }

        .back-btn {
            background: #3498db;
            margin-top: 20px;
        }

        .back-btn:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<?php if (!$isSubmitted): ?>

<!-- ===========================
        หน้าแบบฟอร์ม
=========================== -->
<div class="container">
    <h2>ระบบคำนวณ BMI</h2>

    <form method="post">
        <label>ชื่อ - สกุล :</label>
        <input type="text" name="name" required>

        <label>วันเกิด :</label>
        <input type="date" name="birth" required>

        <label>น้ำหนัก (กก.) :</label>
        <input type="number" name="weight" step="0.1" required>

        <label>ส่วนสูง (ซม.) :</label>
        <input type="number" name="height" required>

        <div style="display: flex; justify-content: space-between;">
            <input type="submit" value="Submit">
            <input type="reset" value="Clear">
        </div>
    </form>
</div>

<?php else: ?>

<!-- ===========================
        หน้าแสดงผล
=========================== -->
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

<div class="result-box">
    <h2>ผลการคำนวณ BMI</h2>

    <div class="info">
        ชื่อ - สกุล : <?= $name ?><br>
        วันเกิด : <?= $birth ?><br>
        อายุ : <?= $age->y ?> ปี <?= $age->m ?> เดือน<br>
        น้ำหนัก : <?= $weight ?> กก.<br>
        ส่วนสูง : <?= $height_cm ?> ซม.<br>
        ค่า BMI : <span class="highlight"><?= number_format($bmi, 2) ?></span><br>
        ผล BMI : <span class="highlight"><?= $result ?></span><br>
    </div>

    <form method="post">
        <button class="back-btn">ย้อนกลับ</button>
    </form>
</div>

<?php endif; ?>

</body>
</html>
