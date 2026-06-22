<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>งานที่ 2 ธนวัฒน์</title>
    <style>
        /* จัดรูปแบบพื้นหลังและฟอนต์ */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5; /* สีพื้นหลังเทาอ่อนๆ สบายตา */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* กล่องแบบฟอร์มสีขาวตรงกลางจอ */
        .form-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px; /* มุมโค้งมน */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* เงาบางๆ ให้ดูมีมิติ */
            width: 100%;
            max-width: 350px;
        }

        /* หัวข้อ */
        h1 {
            font-size: 18px;
            color: #333333;
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #eeeeee;
            padding-bottom: 10px;
        }

        /* ข้อความ Label */
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555555;
            font-size: 14px;
        }

        /* ช่องกรอกข้อมูล */
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            box-sizing: border-box; /* ไม่ให้กล่องล้นเมื่อใส่ padding */
            font-size: 14px;
        }

        /* ปุ่มคำนวณ */
        input[type="submit"] {
            width: 100%;
            background-color: #007bff; /* ปุ่มสีน้ำเงิน */
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        /* เอฟเฟกต์ตอนเอาเมาส์ชี้ที่ปุ่ม */
        input[type="submit"]:hover {
            background-color: #0056b3; /* สีเข้มขึ้นเมื่อเอาเมาส์วาง */
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h1>งานที่ 2 ธนวัฒน์ bit.2/3 เลขที่ 42</h1>
        
        <form action="result.php" method="post">
            <label for="product_name">ด้าน1</label>
            <input type="text" id="product_side1" name="p_side1" placeholder="จำนวณด้าน" required>

            <label for="product_price">ด้าน2:</label>
            <input type="number" id="product_side2" name="p_side2" placeholder="จำนวณด้าน" required>

            <label for="product_qty">ด้าน3:</label>
            <input type="number" id="product_side3" name="p_side3" placeholder="จำนวณด้าน" required>

            <input type="submit" value="คำนวณราคา">
        </form>
    </div>

</body>
</html>