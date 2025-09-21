<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin sinh viên</title>
</head>
<body>
    <h1>Thông tin sinh viên đã nhập</h1>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
        $mssv = isset($_POST['mssv']) ? htmlspecialchars($_POST['mssv']) : 'Không có dữ liệu';
        $ho_ten = isset($_POST['hoten']) ? htmlspecialchars($_POST['hoten']) : 'Không có dữ liệu';
        $gioi_tinh = 'Không có dữ liệu';
        if (isset($_POST['men'])) {
            $gioi_tinh = 'Nam';
        } elseif (isset($_POST['women'])) {
            $gioi_tinh = 'Nữ';
        }
        $ngon_ngu = [];
        if (isset($_POST['c++'])) {
            $ngon_ngu[] = 'C++';
        }
        if (isset($_POST['php'])) {
            $ngon_ngu[] = 'PHP';
        }
        $ngon_ngu_str = count($ngon_ngu) > 0 ? implode(", ", $ngon_ngu) : 'Không có';
        $thanh_pho = isset($_POST['city']) ? htmlspecialchars($_POST['city']) : 'Không có dữ liệu';
        $tin_nhan = isset($_POST['tinnhan']) ? htmlspecialchars($_POST['tinnhan']) : 'Không có dữ liệu';
        
        echo "<p><strong>MSSV:</strong> $mssv</p>";
        echo "<p><strong>Họ tên:</strong> $ho_ten</p>";
        echo "<p><strong>Giới tính:</strong> $gioi_tinh</p>";
        echo "<p><strong>Ngôn ngữ lập trình:</strong> $ngon_ngu_str</p>";
        echo "<p><strong>Thành phố:</strong> $thanh_pho</p>";
        echo "<p><strong>Tin nhắn:</strong> $tin_nhan</p>";
        
    } else {
        echo "<p>Không có dữ liệu nào được gửi đến.</p>";
        echo "<p>Hãy quay lại <a href='index.php'>trang chủ</a> và điền vào form.</p>";
    }
    ?>

</body>
</html>