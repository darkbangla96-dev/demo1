<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>রেজিস্ট্রেশন</title>
    <style>
        body { font-family: 'Arial', sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .box { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 350px; }
        h2 { font-size: 22px; margin-bottom: 5px; }
        p { font-size: 13px; color: #666; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { background: #1a3ab3; color: #fff; border: none; width: 100%; padding: 12px; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .link { display: block; text-align: center; margin-top: 15px; color: #1a3ab3; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>রেজি: করুন</h2>
        <p>অবশ্যই আপনার রানিং Whatsapp নাম্বার দিবেন। অন্যথায় আপনার অ্যাকাউন্ট একটিভ করা হবে না।</p>
        <form action="" method="POST">
            <input type="text" name="name" placeholder="নাম" required>
            <input type="email" name="email" placeholder="ইমেইল" required>
            <input type="text" name="phone" placeholder="মোবাইল নাম্বার (০১xxxxxxxxx)" required>
            <input type="password" name="password" placeholder="পাসওয়ার্ড" required>
            <button type="submit" name="register" class="btn">রেজিস্টার করুন</button>
        </form>
        <a href="login.php" class="link">লগইন করুন ইতিমধ্যে অ্যাকাউন্ট খোলা থাকলে</a>
    </div>

    <?php
    if(isset($_POST['register'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (name, email, phone, password) VALUES ('$name', '$email', '$phone', '$pass')";
        if(mysqli_query($conn, $sql)){
            echo "<script>alert('রেজিস্ট্রেশন সফল!'); window.location='login.php';</script>";
        }
    }
    ?>
</body>
</html>