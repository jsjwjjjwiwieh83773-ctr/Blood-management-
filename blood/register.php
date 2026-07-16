<?php
include 'db.php';

$message = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // ইমেইল আগে থেকে আছে কিনা চেক করা
    $check_email = "SELECT * FROM users WHERE email='$email'";
    $res = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($res) > 0) {
        $message = "<p style='color:red;'>এই ইমেইলটি ইতিমধ্যে ব্যবহার করা হয়েছে!</p>";
    } else {
        $sql = "INSERT INTO users (name, email, password, blood_group, phone, address) 
                VALUES ('$name', '$email', '$password', '$blood_group', '$phone', '$address')";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: login.php");
            exit();
        } else {
            $message = "<p style='color:red;'>ভুল হয়েছে: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Blood Bank</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav><a href="index.php">🩸 Blood Bank</a></nav>

<div class="container" style="max-width: 500px;">
    <h2>রক্তদাতা নিবন্ধন</h2>
    <?php echo $message; ?>
    <form action="register.php" method="POST">
        <div class="form-group">
            <label>নাম</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>ইমেইল</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>পাসওয়ার্ড</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
            <label>রক্তের গ্রুপ</label>
            <select name="blood_group" class="form-control" required>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
            </select>
        </div>
        <div class="form-group">
            <label>মোবাইল নম্বর</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="form-group">
            <label>ঠিকানা</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" name="register" class="btn">নিবন্ধন করুন</button>
    </form>
    <p style="margin-top:15px;">অ্যাকাউন্ট আছে? <a href="login.php">লগইন করুন</a></p>
</div>
</body>
</html>