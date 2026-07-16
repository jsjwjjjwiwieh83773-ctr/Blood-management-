<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// আপডেট সাবমিট হলে
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $update_sql = "UPDATE users SET name='$name', blood_group='$blood_group', phone='$phone', address='$address' WHERE id=$user_id";
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['user_name'] = $name;
        $message = "<p style='color:green;'>প্রোফাইল সফলভাবে আপডেট হয়েছে!</p>";
    } else {
        $message = "<p style='color:red;'>আপডেট করা যায়নি।</p>";
    }
}

// ইউজারের ডেটা তুলে আনা
$sql = "SELECT * FROM users WHERE id=$user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav>
    <a href="index.php">🩸 Blood Bank</a>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php" class="btn" style="background:#fff; color:#dc3545;">Logout</a>
    </div>
</nav>

<div class="container" style="max-width: 500px;">
    <h2>আমার প্রোফাইল</h2>
    <?php echo $message; ?>
    <form action="profile.php" method="POST">
        <div class="form-group">
            <label>নাম</label>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" class="form-control" required>
        </div>
        <div class="form-group">
            <label>ইমেইল (পরিবর্তনযোগ্য নয়)</label>
            <input type="email" value="<?php echo $user['email']; ?>" class="form-control" readonly style="background:#eee;">
        </div>
        <div class="form-group">
            <label>রক্তের গ্রুপ</label>
            <select name="blood_group" class="form-control" required>
                <?php
                $groups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
                foreach($groups as $g) {
                    $selected = ($user['blood_group'] == $g) ? "selected" : "";
                    echo "<option value='$g' $selected>$g</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>মোবাইল নম্বর</label>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>" class="form-control" required>
        </div>
        <div class="form-group">
            <label>ঠিকানা</label>
            <textarea name="address" class="form-control" rows="3" required><?php echo $user['address']; ?></textarea>
        </div>
        <button type="submit" name="update" class="btn">আপডেট করুন</button>
    </form>
</div>
</body>
</html>