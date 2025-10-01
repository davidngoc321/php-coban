<?php
require_once '../connect_db.php';
date_default_timezone_set("Asia/Ho_Chi_Minh");
session_start();

if (isset($_SESSION['admin']))
  header("location:index.php");

if (!empty($_POST)) {
  $username = $_POST["ten_dang_nhap"];
  $password = $_POST["mat_khau"];

  $db = new Database();
  $sql = "SELECT * FROM `quan_tri_vien` WHERE `ten_dang_nhap` = ?";
  $result = $db->getOne($sql, [$username]);

  if (!empty($result)) {
    if ($result['ten_dang_nhap'] == $username && password_verify($password, $result['mat_khau'])) {
      $sql = "UPDATE `quan_tri_vien` SET `lan_dang_nhap_cuoi`= :lan_dang_nhap_cuoi WHERE `ten_dang_nhap` = :ten_dang_nhap";
      $db->query($sql, ['lan_dang_nhap_cuoi' => date('Y-m-d H:i:s'), 'ten_dang_nhap' => $username]);

      $_SESSION['admin'] = $username;
      header("location:index.php");
    }
  } else
    $_SESSION['err_admin'] = 'Lỗi sai tên đăng nhập hoặc mật khẩu!';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
  >
  <title>Đăng nhập quản trị viên</title>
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
    }
  </style>
</head>

<body>
  <div style="display: flex;
            align-items: center;
            justify-content: center;">
    <form method="post">
      <h1>Đăng nhập quản trị viên</h1>

      <div style="display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;">
        <p class="error">
          <?php
          if (isset($_SESSION['err_admin'])) {
            echo $_SESSION['err_admin'];
            unset($_SESSION['err_admin']);
          }
          ?>
        </p>

        <div class="item">
          <label>Tên đăng nhập</label>
          <input
            type="text"
            name="ten_dang_nhap"
          >
        </div>

        <div class="item">
          <label>Mật khẩu</label>
          <input
            type="password"
            name="mat_khau"
          >
        </div>

        <button
          type="submit"
          style="display: block;
              text-align: center;"
        >Đăng nhập</button>
      </div>
    </form>
  </div>
</body>

</html>