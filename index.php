<?php
$conn = new mysqli("localhost","root","","qlbanhang");
$conn->set_charset("utf8");

// THÊM
if (isset($_POST['add'])) {
    $conn->query("INSERT INTO users(Username,Password,FullName,RoleID,Status)
    VALUES(
        '{$_POST['username']}',
        '{$_POST['password']}',
        '{$_POST['fullname']}',
        {$_POST['role']},
        {$_POST['status']}
    )");
    header("Location:index.php"); exit;
}

// XÓA
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM users WHERE UserID=".$_GET['delete']);
    header("Location:index.php"); exit;
}

// SỬA (🔥 CÁI NÀY TRƯỚC ĐÂY KHÔNG CHẠY)
if (isset($_POST['update'])) {
    $conn->query("
        UPDATE users SET
        Username='{$_POST['username']}',
        FullName='{$_POST['fullname']}',
        RoleID={$_POST['role']},
        Status={$_POST['status']}
        WHERE UserID={$_POST['id']}
    ");
    header("Location:index.php"); exit;
}

// TÌM KIẾM
$search = $_GET['search'] ?? '';
$result = $conn->query("
    SELECT u.*, r.RoleName
    FROM users u
    LEFT JOIN roles r ON u.RoleID=r.RoleID
    WHERE Username LIKE '%$search%' OR FullName LIKE '%$search%'
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<h4 class="bg-primary text-white p-3">Quản lý người dùng</h4>

<form class="d-flex my-3">
    <input class="form-control" name="search" placeholder="Tìm kiếm">
    <button class="btn btn-primary ms-2">Tìm</button>
</form>

<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
➕ Thêm
</button>

<table class="table table-bordered bg-white">
<tr class="table-dark">
<th>Username</th>
<th>Họ tên</th>
<th>Quyền</th>
<th>Trạng thái</th>
<th>Hành động</th>
</tr>

<?php while($u=$result->fetch_assoc()): ?>
<tr>
<td><?= $u['Username'] ?></td>
<td><?= $u['FullName'] ?></td>
<td><?= $u['RoleName'] ?></td>
<td><?= $u['Status']?'Hoạt động':'Khóa' ?></td>
<td>
<button class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#edit<?= $u['UserID'] ?>">Sửa</button>

<a href="?delete=<?= $u['UserID'] ?>"
onclick="return confirm('Xóa?')"
class="btn btn-danger btn-sm">Xóa</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- 🔥 MODAL SỬA – ĐẶT NGOÀI TABLE -->
<?php
$rs = $conn->query("SELECT * FROM users");
while($e=$rs->fetch_assoc()):
?>
<div class="modal fade" id="edit<?= $e['UserID'] ?>">
<div class="modal-dialog">
<form method="post" class="modal-content">
<input type="hidden" name="id" value="<?= $e['UserID'] ?>">

<div class="modal-header bg-warning">
<h5>Sửa user</h5>
</div>

<div class="modal-body">
<input name="username" value="<?= $e['Username'] ?>" class="form-control mb-2">
<input name="fullname" value="<?= $e['FullName'] ?>" class="form-control mb-2">

<select name="role" class="form-control mb-2">
<option value="1" <?= $e['RoleID']==1?'selected':'' ?>>Admin</option>
<option value="2" <?= $e['RoleID']==2?'selected':'' ?>>Nhân viên</option>
</select>

<select name="status" class="form-control">
<option value="1" <?= $e['Status']==1?'selected':'' ?>>Hoạt động</option>
<option value="0" <?= $e['Status']==0?'selected':'' ?>>Khóa</option>
</select>
</div>

<div class="modal-footer">
<button name="update" class="btn btn-primary">Lưu</button>
</div>
</form>
</div>
</div>
<?php endwhile; ?>

<!-- MODAL THÊM -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<form method="post" class="modal-content">
<div class="modal-header bg-success text-white">
<h5>Thêm user</h5>
</div>
<div class="modal-body">
<input name="username" class="form-control mb-2" placeholder="Username">
<input name="password" class="form-control mb-2" placeholder="Password">
<input name="fullname" class="form-control mb-2" placeholder="Họ tên">
<select name="role" class="form-control mb-2">
<option value="1">Admin</option>
<option value="2">Nhân viên</option>
</select>
<select name="status" class="form-control">
<option value="1">Hoạt động</option>
<option value="0">Khóa</option>
</select>
</div>
<div class="modal-footer">
<button name="add" class="btn btn-success">Thêm</button>
</div>
</form>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
