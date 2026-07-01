<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
</head>
<body>
    <h2>Danh sách Học sinh - Sinh viên</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Mã SV</th>
            <th>Họ tên</th>
            <th>Lớp</th>
        </tr>
        <?php foreach ($data['students'] as $sv): ?>
        <tr>
            <td><?php echo $sv['ma_sv']; ?></td>
            <td><?php echo $sv['ten']; ?></td>
            <td><?php echo $sv['lop']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
