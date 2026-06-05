<?php
$conn = new mysqli("localhost", "root", "", "pj1");
$sql = "SELECT * FROM authors";
$result = $conn->query($sql);
?>

<div class="container">
    <h2>Danh sách Tác giả ✍️</h2>
    <table class="table table-bordered">
        <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Tên Tác giả</th>
            <th>Tiểu sử</th>
            <th>Thông tin khác</th>
            <th>Hành động</th>
        </tr>
        </thead>
        <tbody>
<?php while ($row = $result->fetch_assoc()) { ?>
          <tr>
                <td><?= $row['author_ID'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['biography'] ?></td>
                <td><?= $row['other_info'] ?></td>>
                <td><button class="btn btn-danger btn-sm">Xóa</button></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
