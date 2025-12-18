<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>คำนวณ BMI</title>

<style>
    body {
        font-family: sans-serif;
        background: #eef6ff;
        padding: 30px;
        display: flex;
        justify-content: center;
    }
    .box {
        background: #fff;
        padding: 20px;
        width: 350px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
    }
    label {
        font-weight: bold;
    }
    input {
        width: 100%;
        padding: 8px;
        margin: 8px 0 15px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        background: #3498db;
        color: #fff;
        cursor: pointer;
    }
    button[type="reset"] {
        background: #e74c3c;
    }
</style>
</head>

<body>

<div class="box">
    <h2>คำนวณ BMI</h2>

    <form action="result.php" method="POST">
        <label>ชื่อ - นามสกุล</label>
        <input type="text" name="fullname" required>

        <label>วันเกิด</label>
        <input type="date" name="dob" required>

        <label>น้ำหนัก (กก.)</label>
        <input type="number" name="weight" step="0.1" required>

        <label>ส่วนสูง (ซม.)</label>
        <input type="number" name="height" step="0.1" required>

        <button type="submit">คำนวณ</button>
        <button type="reset">ล้างข้อมูล</button>
    </form>
</div>

</body>
</html>
