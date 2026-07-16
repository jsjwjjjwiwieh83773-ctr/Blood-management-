<?php
// ডাটাবেজ কনফিগারেশন
$host = "localhost";
$db_user = "root"; // আপনার MySQL ইউজারনেম
$db_pass = "";     // আপনার MySQL পাসওয়ার্ড
$db_name = "blood_management";

// ডাটাবেজ কানেকশন তৈরি
$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

// কানেকশন চেক করা
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// সেশন স্টার্ট করা
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>