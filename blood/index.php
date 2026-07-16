<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blood Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <a href="index.php" style="font-size: 24px;">🩸 Blood Bank</a>
    <div>
        <a href="donor_list.php">Donors</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php" class="btn" style="background:#fff; color:#dc3545;">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container" style="text-align: center; padding: 50px 20px;">
    <h1>রক্তদান মহৎ দান — একটি জীবন বাঁচান</h1>
    <p style="margin: 20px 0; color: #666;">আপনার রক্তে বেঁচে যেতে পারে আরেকটি মানুষের মূল্যবান জীবন। আজই রক্তদাতা হিসেবে নাম লেখান।</p>
    <a href="register.php" class="btn" style="font-size: 18px; padding: 12px 30px;">রক্তদাতা হোন</a>
    <a href="donor_list.php" class="btn" style="font-size: 18px; padding: 12px 30px; background:#333;">রক্ত খুঁজুন</a>
</div>

</body>
</html>