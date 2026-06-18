<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลลัพธ์การแปลงหน่วย</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background-color: #f4f4f9; }
        .container { max-width: 400px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .result { font-size: 20px; font-weight: bold; color: #28a745; margin: 20px 0; }
        a { display: inline-block; margin-top: 10px; color: #007BFF; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <h2>ผลลัพธ์การคำนวณ</h2>
    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['liters'])) {
        // รับค่าลิตรจากฟอร์ม และแปลงเป็นตัวเลข (float)
        $liters = floatval($_POST['liters']);
        
        // สูตรคำนวณ: 1 ลิตร ≈ 0.264172 แกลลอน (US)
        $conversion_rate = 3.785 ;
        $gallons = $liters / $conversion_rate;

        // แสดงผลลัพธ์ (ทศนิยม 4 ตำแหน่งเพื่อความแม่นยำ)
        echo "<p>จำนวนลิตรที่กรอก: <strong>" . number_format($liters, 2) . " ลิตร</strong></p>";
        echo "<div class='result'>= " . number_format($gallons, 4) . " แกลลอน</div>";
    } else {
        echo "<p style='color:red;'>เกิดข้อผิดพลาด: ไม่พบข้อมูลที่ส่งมา</p>";
    }
    ?>
    
    <br>
    <a href="index.php">← กลับไปหน้าแรก</a>
</div>

</body>
</html>