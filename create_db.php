<?php
    $host = 'localhost';
    $user = 'root';
    $pass = 'abc@123';
    $sql_file = __DIR__ . '/database.sql';

    $conn = new mysqli($host, $user, $pass);
    if ($conn->connect_error) {
        die("Kết nối thất bại: ".$conn->connect_error);
    }

    if(!file_exists($sql_file)) {
        die("Không tìm thấy file SQL: ". $sql_file);
    }
    //chay file sql
    $sql = file_get_contents($sql_file);
    $queries = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($queries as $query) {
        if ($query) {
            if (!$conn->query($query)) {
                echo "<p style='color:red;'>Lỗi: " . $conn->error . "</p>";
            }
        }
    }

   $insert_data = "
        INSERT INTO users (username, password, fullname) VALUES
        ('admin', '" . password_hash('123', PASSWORD_DEFAULT) . "', 'Quản trị viên');

        INSERT INTO students (st_id, st_name, st_class, st_gender, st_date, st_address) VALUES
        ('SV001', 'HỨA HÙNG ĐỆ', 'K9TIN', 'Nam', '2002-09-15', 'Lạng Sơn'),
        ('SV002', 'LÝ LINH HẠNH', 'K10TIN', 'Nữ', '2003-09-15', 'Đông Kinh, Lạng Sơn'),
        ('SV003', 'HỨA THANH PHONG', 'K9TIN', 'Nam', '2002-03-15', 'Đồng Đăng, Lạng Sơn'),
        ('SV004', 'HOÀNG VĂN BÍT', 'K10TIN', 'Nam', '2003-02-01', 'Cao Bằng');

        INSERT INTO subjects (sj_id, sj_name, sj_credit) VALUES
        ('SJ001', 'Cơ sở dữ liệu', 3),
        ('SJ002', 'Lập trình Web', 4),
        ('SJ003', 'Toán rời rạc', 2);

        INSERT INTO scores (st_id, sj_id, score1, score2, score3) VALUES
        ('SV001', 'SJ001', 7.5, 8.0, 9.0),
        ('SV003', 'SJ001', 6.5, 7.0, 8.0);
        ";

    // ====== Chạy nhiều câu lệnh INSERT cùng lúc ======
    if ($conn->multi_query($insert_data)) {
        do {
            // Bỏ qua kết quả trung gian
        } while ($conn->more_results() && $conn->next_result());
    }
    $conn->close();

?>