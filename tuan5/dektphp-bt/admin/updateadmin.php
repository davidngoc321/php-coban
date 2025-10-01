<?php
require_once "../connect_db.php";

session_start();

if (!isset($_SESSION['admin']))
  header("location:login.php");

$db = new Database();

if (!empty($_POST)) {
  $sql = "UPDATE `quan_tri_vien` SET `ho_ten` = :ho_ten, `email` = :email WHERE `ten_dang_nhap` = :ten_dang_nhap";
  $params = array_merge($_POST, ['ten_dang_nhap' => $_SESSION['admin']]);

  $_SESSION['toast'] = ($db->query($sql, $params))
    ? "Update thông tin admin thành công!"
    : "Đã có lỗi khi update thông tin admin!";
}

$sql = "SELECT * FROM `quan_tri_vien` WHERE `ten_dang_nhap` = ?";
$admin = $db->getOne($sql, [$_SESSION['admin']]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
  >
  <title>Update Admin</title>
  <style>
    .item {
      width: 80%;
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
    }
    .error {
      color: red;
      font-weight: bold;
      margin: 0px 0px 20px 0px;
    }
  </style>
</head>

<body>
  <?php require_once "sidenav.php"; ?>
  <div style="display: flex;
            align-items: center;
            justify-content: center;">
    <form method="POST">
      <h1 style="text-align: center;">Sửa thông tin quản trị viên</h1>

      <div style="display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;">
        <p class="error">
          <?php
          if (isset($_SESSION['toast'])) {
            echo $_SESSION['toast'];
            unset($_SESSION['toast']);
          }
          ?>
        </p>

        <div class="item">
          <label
            for="ten_dang_nhap"
            style="text-align: left;"
          >Tên đăng nhập:</label>
          <input
            type="text"
            name="ten_dang_nhap"
            disabled
            value="<?php echo $admin['ten_dang_nhap'] ?>"
          >
        </div>

        <div class="item">
          <label for="ho_ten">Họ và tên:</label>
          <input
            type="text"
            name="ho_ten"
            value="<?php echo $admin['ho_ten'] ?>"
          >
        </div>

        <div class="item">
          <label for="email">Email:</label>
          <input
            type="text"
            name="email"
            value="<?php echo $admin['email'] ?>"
          >
        </div>

        <div style="display: flex; justify-content: space-between; width: 50%;">
          <a href="<?php echo INDEX_URL."/admin" ?>">Quay về</a>
          <button type="submit">Sửa</button>
        </div>
      </div>
    </form>
  </div>
</body>

</html>