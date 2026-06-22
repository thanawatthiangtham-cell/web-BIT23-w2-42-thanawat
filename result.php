<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณ</title>
    <style>
        /* จัดรูปแบบพื้นหลังและฟอนต์ให้เข้ากับหน้าแรก */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* กล่องแสดงผลสีขาวตรงกลางจอ */
        .result-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
        }

        h2 {
            font-size: 20px;
            color: #333333;
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #eeeeee;
            padding-bottom: 10px;
        }

        /* จัดระเบียบข้อความแสดงผล */
        p {
            font-size: 16px;
            color: #555555;
            margin: 10px 0;
            display: flex;
            justify-content: space-between; /* ดันข้อความให้ชิดซ้าย-ขวา */
        }

        /* กล่องเน้นราคารวม */
        .total-box {
            font-size: 18px;
            font-weight: bold;
            color: #d9534f; /* ตัวอักษรสีแดงให้เห็นชัดเจน */
            background-color: #f9f2f2;
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
            text-align: center;
            border: 1px solid #ebccd1;
        }

        /* ปุ่มกลับหน้าแรก */
        .btn-back {
            display: block;
            width: 100%;
            text-align: center;
            background-color: #6c757d; /* ปุ่มสีเทา */
            color: white;
            padding: 10px 0;
            margin-top: 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>

    <div class="result-container">
        <h2>เส้นรอบรูปสามเหลี่ยม</h2>

        <?php
            // 1. รับค่าที่ส่งมาจากฟอร์ม (หน้า index)
            $p_side1 = $_POST['p_side1'];
            $p_side2 = $_POST['p_side2'];
            $p_side3 = $_POST['p_side3'];

            // 2. แสดงรายละเอียดสินค้า
            echo "<p><span>ด้าน1:</span> <strong>$p_side1</strong></p>";
            echo "<p><span>ด้าน2:</span> <strong>$p_side2 </strong></p>";
            echo "<p><span>ด้าน3:</span> <strong>$p_side3 </strong></p>";
            
            // 3. คำนวณราคาสุทธิ (ราคา x จำนวน)
            $total = $p_side1 + $p_side2 + $p_side3;
            
            // 4. แสดงราคารวม
            echo "<div class='total-box'> รวมด้าน = : $total </div>";
        ?>

        <!-- ลิงก์กลับไปหน้าฟอร์ม (เช็คชื่อไฟล์ของคุณให้ตรงกันด้วยนะครับ) -->
        <a href="index.html" class="btn-back">กลับไปหน้าแรก</a>
    </div>

</body>
</html>