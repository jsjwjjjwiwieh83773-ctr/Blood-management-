
<?php
include 'db.php';

$message = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "<p style='color:red;'>ভুল পাসওয়ার্ড!</p>";
        }
    } else {
        $message = "<p style='color:red;'>এই ইমেইলে কোনো অ্যাকাউন্ট পাওয়া যায়নি!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Blood Bank</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav><a href="index.php">🩸 Blood Bank</a></nav>

<div class="container" style="max-width: 400px;">
    <h2>লগইন করুন</h2>
    <?php echo $message; ?>
    <form action="dashboard.php" method="POST">
        <div class="form-group">
            <label>ইমেইল</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>পাসওয়ার্ড</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn">লগইন</button>
    </form>
    <p style="margin-top:15px;">নতুন ইউজার? <a href="register.php">রেজিস্ট্রেশন করুন</a></p>
</div>
</body>
</html>