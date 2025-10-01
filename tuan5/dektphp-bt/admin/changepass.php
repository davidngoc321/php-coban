<?php
require_once "../connect_db.php";

session_start();

if (!isset($_SESSION['admin']))
  header("location:login.php");

$db = new Database();

function getData() {
  global $db;
  $sql = "SELECT * FROM `quan_tri_vien` WHERE `ten_dang_nhap` = ?";
  return $db->getOne($sql, [$_SESSION['admin']]);
}

if (!empty($_POST)) {
  $result = getData();

  if (
    $result
    && password_verify($_POST['passwordcu'], $result['mat_khau'])
    && $_POST['passwordmoixn'] == $_POST['passwordmoi']
  ) {
    $data = [
      'mat_khau' => password_hash($_POST['passwordmoi'], PASSWORD_DEFAULT),
      'ten_dang_nhap' => $_POST['ten_dang_nhap']
    ];
    $sql = "UPDATE `quan_tri_vien` SET `mat_khau` = :mat_khau WHERE `ten_dang_nhap` = :ten_dang_nhap";
    $_SESSION['toast'] = ($db->query($sql, $data))
      ? "Đổi mật khẩu admin thành công!"
      : "Đã có lỗi khi đổi mật khẩu admin!";
  } else
    $_SESSION['toast'] = "Sai thông tin mật khẩu!";
}

$result = getData();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
  >
  <title>Đổi mật khẩu admin</title>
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
    <form method="post">
      <h1 style="text-align: center;">Đổi mật khẩu quản trị viên</h1>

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
          <label for="ten_dang_nhap">Tên đăng nhập</label>
          <input
            type="text"
            name="ten_dang_nhap"
            disabled
            value="<?php echo $result['ten_dang_nhap'] ?>"
          >
        </div>

        <div class="item">
          <label for="passwordcu">Mật khẩu hiện tại</label>
          <input
            type="password"
            name="passwordcu"
          >
        </div>

        <div class="item">
          <label for="passwordmoi">Mật khẩu mới</label>
          <input
            type="password"
            name="passwordmoi"
          >
        </div>

        <div class="item">
          <label for="passwordmoixn">Xác nhận mật khẩu mới</label>
          <input
            type="password"
            name="passwordmoixn"
          >
        </div>

        <button type="submit">Đổi mật khẩu</button>
      </div>
    </form>
  </div>
</body>

</html>