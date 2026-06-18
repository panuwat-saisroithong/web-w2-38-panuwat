<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แปลงหน่วย ลิตร เป็น แกลลอน</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background-color: #f4f4f9; }
        .container { max-width: 400px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input[type="number"] { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; }
        button { background-color: #007BFF; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2>แปลงหน่วยปริมาตร</h2>
    <form action="result.php" method="POST">
        <label for="liters">กรอกจำนวน (ลิตร):</label>
        <input type="number" id="liters" name="liters" step="any" min="0" required placeholder="ตัวอย่าง: 10">
        <button type="submit">แปลงเป็นแกลลอน</button>
    </form>
</div>

</body>
</html>