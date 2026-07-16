<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Blood Bank</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav>
    <a href="index.php">🩸 Blood Bank</a>
    <div>
        <a href="donor_list.php">Donors</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php" class="btn" style="background:#fff; color:#dc3545;">Logout</a>
    </div>
</nav>

<div class="container">
    <h2>স্বাগতম, <?php echo $_SESSION['user_name']; ?>!</h2>
    <p style="margin-top: 10px;">আপনার ড্যাশবোর্ডে আপনাকে স্বাগতম। এখান থেকে আপনি রক্তদাতার তালিকা দেখতে পারেন এবং আপনার প্রোফাইল আপডেট করতে পারেন।</p>
    
    <div style="margin-top: 30px;">
        <a href="profile.php" class="btn">আমার প্রোফাইল</a>
        <a href="donor_list.php" class="btn" style="background:#333;">রক্তদাতার তালিকা</a>
    </div>
</div>
</body>
</html>