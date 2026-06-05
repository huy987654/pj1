<?php
$conn = new mysqli("localhost", "root", "", "pj1(1)");

$sql = "SELECT * FROM categories";
$result = $conn->query($sql);
?>

<div class="container" >
    <h2>Danh sách Danh mục </h2>
    <a href="Layout/Category/add_category.php" class="btn btn-primary">Thêm danh mục</a>

    <table class="table table-bordered">
        <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Tên Danh mục</th>
            <th>Mô tả</th>
            <th>Hành động</th>
        </tr>
        </thead>
        <tbody>
<?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= $row['category_id'] ?></td>
              <td><?= $row['category_name'] ?></td>
              <td><?= $row['description'] ?></td>
                <td>
                    <a onclick="return confirm('Xác nhận xóa?')"
                       href="?page=delete_category&category_id=<?= $row['category_id'] ?>"
                       class="btn btn-danger">Xóa</a>
                </td>            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
