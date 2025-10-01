<?php
require_once "../connect_db.php";
session_start();

if (!isset($_SESSION['admin']))
  header("location:login.php");

$db = new Database();

function getData() {
  global $db;
  $sql = "SELECT * FROM `sinh_vien` WHERE `mssv` = ?";
  return $db->getOne($sql, [$_GET['mssv']]);
}

if (!empty($_POST)) {
  $sql = "UPDATE `sinh_vien` SET
          `mssv` = :mssv, `ho_ten` = :ho_ten,
          `gioi_tinh`= :gioi_tinh,`ngay_sinh`= :ngay_sinh,`cccd`= :cccd,
          `sdt`= :sdt,`noi_sinh`= :noi_sinh,`dia_chi`= :dia_chi
          WHERE `mssv` = :mssv2";
  if ($db->query($sql, array_merge($_POST, ['mssv2' => $_GET['mssv']])))
    $_SESSION['success_addsv'] = 'Cập nhật sinh viên thành công';
  else
    $_SESSION['err_addsv'] = 'Lỗi không thể cập nhật sinh viên!';
}
$svData = getData();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
  >
  <title>Thêm sinh viên</title>
  <style>
    .item {
      width: 100%;
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
    }

    .error {
      color: red;
      font-weight: bold;
      margin: 0px 0px 20px 0px;
    }

    .success {
      color: green;
      font-weight: bold;
      margin: 0px 0px 20px 0px;
    }
  </style>
</head>

<body>
  <?php require_once "sidenav.php" ?>
  <div style="display: flex;
            align-items: center;
            justify-content: center;">
    <form method="POST">
      <h1 style="text-align: center;">Thêm sinh viên</h1>

      <div style="display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;">
        <?php if (isset($_SESSION['success_addsv'])): ?>
          <p class="success">
            <?php
            echo $_SESSION['success_addsv'];
            unset($_SESSION['success_addsv']);
            ?>
          </p>
        <?php elseif (isset($_SESSION['err_addsv'])): ?>
          <p class="error">
            <?php
            echo $_SESSION['err_addsv'];
            unset($_SESSION['err_addsv']);
            ?>
          </p>
        <?php endif; ?>
        <div class="item">
          <label>MSSV:</label>
          <input
            type="text"
            name="mssv"
            value="<?php echo $svData['mssv'] ?>"
          >
        </div>

        <div class="item">
          <label>Họ và tên:</label>
          <input
            type="text"
            name="ho_ten"
            value="<?php echo $svData['ho_ten'] ?>"
          >
        </div>

        <div class="item">
          <label>Giới tính:</label>
          <div>
            <label>Nam</label>
            <input
              type="radio"
              name="gioi_tinh"
              value="0"
              <?php echo $svData['gioi_tinh'] == 0 ? 'checked' : '' ?>
            >
            <label>Nữ</label>
            <input
              type="radio"
              name="gioi_tinh"
              value="1"
              <?php echo $svData['gioi_tinh'] == 1 ? 'checked' : '' ?>
            >
          </div>
        </div>

        <div class="item">
          <label>Ngày sinh:</label>
          <input
            type="date"
            name="ngay_sinh"
            value="<?php echo $svData['ngay_sinh'] ?>"
          >
        </div>

        <div class="item">
          <label>CCCD:</label>
          <input
            type="text"
            name="cccd"
            value="<?php echo $svData['cccd'] ?>"
          >
        </div>

        <div class="item">
          <label>SĐT:</label>
          <input
            type="text"
            name="sdt"
            value="<?php echo $svData['sdt'] ?>"
          >
        </div>

        <div class="item">
          <label>Nơi sinh:</label>
          <input
            type="text"
            name="noi_sinh"
            value="<?php echo $svData['noi_sinh'] ?>"
          >
        </div>

        <div class="item">
          <label>Địa chỉ:</label>
          <textarea
            rows="5"
            name="dia_chi"
          ><?php echo filter_var(htmlspecialchars($svData['dia_chi']), FILTER_SANITIZE_SPECIAL_CHARS) ?></textarea>
        </div>

        <div class="item">
          <a href="<?php echo INDEX_URL."/admin" ?>">Quay về</a>
          <button type="submit">Cập nhật</button>
        </div>
      </div>
    </form>
  </div>
</body>

</html>