<?php
// Bật hiển thị lỗi (chỉ bật khi phát triển)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Kết nối CSDL MySQL (thay thông tin phù hợp)
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "ten_database";

$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Ví dụ: Lấy dữ liệu từ bảng users
$sql    = "SELECT id, name, email FROM users";
$result = $conn->query($sql);

echo "<h1>Danh sách người dùng</h1>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . " - Tên: " . $row["name"] . " - Email: " . $row["email"] . "<br>";
    }
} else {
    echo "Không có dữ liệu.";
}

$conn->close();
?>
