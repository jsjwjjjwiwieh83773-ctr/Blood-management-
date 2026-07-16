<?php
include 'db.php';

$search_group = "";
$query = "SELECT name, blood_group, phone, address FROM users";

if (isset($_GET['blood_group']) && !empty($_GET['blood_group'])) {
    $search_group = mysqli_real_escape_string($conn, $_GET['blood_group']);
    $query = "SELECT name, blood_group, phone, address FROM users WHERE blood_group='$search_group'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donor List</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav>
    <a href="index.php">🩸 Blood Bank</a>
    <div>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <h2>রক্তদাতাদের তালিকা</h2>
    
    <form action="donor_list.php" method="GET" style="margin: 20px 0; display: flex; gap: 10px;">
        <select name="blood_group" class="form-control" style="max-width: 200px;">
            <option value="">সব গ্রুপ</option>
            <option value="A+" <?php if($search_group=='A+') echo 'selected'; ?>>A+</option>
            <option value="A-" <?php if($search_group=='A-') echo 'selected'; ?>>A-</option>
            <option value="B+" <?php if($search_group=='B+') echo 'selected'; ?>>B+</option>
            <option value="B-" <?php if($search_group=='B-') echo 'selected'; ?>>B-</option>
            <option value="O+" <?php if($search_group=='O+') echo 'selected'; ?>>O+</option>
            <option value="O-" <?php if($search_group=='O-') echo 'selected'; ?>>O-</option>
            <option value="AB+" <?php if($search_group=='AB+') echo 'selected'; ?>>AB+</option>
            <option value="AB-" <?php if($search_group=='AB-') echo 'selected'; ?>>AB-</option>
        </select>
        <button type="submit" class="btn">খুঁজুন</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>নাম</th>
                <th>রক্তের গ্রুপ</th>
                <th>মোবাইল নম্বর</th>
                <th>ঠিকানা</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><strong style="color: #dc3545;"><?php echo $row['blood_group']; ?></strong></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['address']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">কোনো রক্তদাতা পাওয়া যায়নি।</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>