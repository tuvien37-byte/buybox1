<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XAMPP - Danh sách dự án</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px 20px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        h1 {
            color: #fb7217; /* Màu cam XAMPP */
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
            margin-top: 0;
        }
        .quick-links {
            margin-bottom: 25px;
        }
        .quick-links a {
            display: inline-block;
            background: #e9ecef;
            color: #495057;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 10px;
            font-weight: bold;
            transition: 0.2s;
        }
        .quick-links a:hover {
            background: #fb7217;
            color: #fff;
        }
        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        li {
            border-bottom: 1px solid #f0f0f0;
        }
        li a {
            display: block;
            padding: 12px 15px;
            color: #007bff;
            text-decoration: none;
            font-size: 1.1rem;
            transition: 0.15s;
        }
        li a:hover {
            background-color: #f8f9fa;
            color: #0056b3;
            padding-left: 20px;
        }
        .folder-icon {
            margin-right: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Trang quản lý dự án XAMPP</h1>
    
    <div class="quick-links">
        <a href="/dashboard/" target="_blank">Dashboard Gốc</a>
        <a href="/phpmyadmin/" target="_blank">phpMyAdmin</a>
        <a href="http://localhost" target="_blank">Refresh</a>
    </div>

    <h3>Thư mục dự án của bạn (htdocs):</h3>
    <ul>
        <?php
        // Thư mục hiện tại (htdocs)
        $dir = "./"; 
        
        // Mở thư mục và đọc danh sách
        if (is_dir($dir)) {
            if ($dh = opendir($dir)) {
                $has_folder = false;
                while (($file = readdir($dh)) !== false) {
                    // Chỉ hiển thị các thư mục và bỏ qua các file ẩn/file hệ thống/thư mục sao lưu
                    if (is_dir($dir . $file) && $file != "." && $file != ".." && $file != "_dashboard_goc") {
                        echo "<li><a href='/{$file}/'><span class='folder-icon'>📁</span> {$file}</a></li>";
                        $has_folder = true;
                    }
                }
                closedir($dh);
                
                if (!$has_folder) {
                    echo "<p style='color: #888;'>Chưa có thư mục dự án nào trong htdocs.</p>";
                }
            }
        }
        ?>
    </ul>
</div>

</body>
</html>