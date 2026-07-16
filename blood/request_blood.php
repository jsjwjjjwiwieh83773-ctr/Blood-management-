<?php
include 'db.php';

$message = "";

if (isset($_POST['submit_request'])) {
    $patient_name = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
    $hospital = mysqli_real_escape_string($conn, $_POST['hospital']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);

    $sql = "INSERT INTO blood_requests (patient_name, blood_group, hospital, phone, details) 
            VALUES ('$patient_name', '$blood_group', '$hospital', '$phone', '$details')";

    if (mysqli_query($conn, $sql)) {
        $message = "<p style='color:green;'>রক্তের আবেদনটি সফলভাবে জমা হয়েছে!</p>";
    } else {
        $message = "<p style='color:red;'>আবেদন জমা দেওয়া যায়নি: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Blood</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav>
    <a href="index.php">🩸 Blood Bank</a>
    <div>
        <a href="donor_list.php">Donors</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container" style="max-width: 500px;">
    <h2>রক্তের জন্য আবেদন (Blood Request)</h2>
    <?php echo $message; ?>
    <form action="request_blood.php" method="POST">
        <div class="form-group">
            <label>রোগীর নাম</label>
            <input type="text" name="patient_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>প্রয়োজনীয় রক্তের গ্রুপ</label>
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
            <label>হাসপাতালের নাম ও ঠিকানা</label>
            <input type="text" name="hospital" class="form-control" required>
        </div>
        <div class="form-group">
            <label>যোগাযোগের নম্বর</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="form-group">
            <label>অন্যান্য বিস্তারিত (কবে লাগবে, কত ব্যাগ ইত্যাদি)</label>
            <textarea name="details" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" name="submit_request" class="btn">আবেদন সাবমিট করুন</button>
    </form>
</div>
</body>
</html>