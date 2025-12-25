<?php include('db.php'); session_start(); ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>লগইন</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); width: 320px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .login-btn { background: #007bff; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; font-size: 16px; }
    </style>
</head>
<body>
    <div class="login-box">
        <div style="font-weight: bold; margin-bottom: 20px; color: #007bff;">কাস্টমার সার্ভিস লোগো</div>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="login-btn">লগইন</button>
        </form>
        <p style="font-size: 14px; margin-top: 15px;">
            <a href="index.php" style="text-decoration:none; color:#007bff;">অ্যাকাউন্ট নেই? নতুন অ্যাকাউন্ট তৈরি করুন</a>
        </p>
    </div>

    <?php
    if(isset($_POST['login'])){
        $email = $_POST['email'];
        $password = $_POST['password'];
        $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        $user = mysqli_fetch_assoc($res);
        if($user && password_verify($password, $user['password'])){
            echo "<script>alert('লগইন সফল!');</script>";
        } else {
            echo "<script>alert('ভুল তথ্য!');</script>";
        }
    }
    ?>
</body>
</html>