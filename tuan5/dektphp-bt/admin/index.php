<?php
require_once "../connect_db.php";
session_start();

if (!isset($_SESSION["admin"]))
  header("location:login.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
  >
  <title>Dashboard</title>
</head>

<body>
  <?php require_once "sidenav.php" ?>
  <div style="display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;">
    <h1 style="margin: 10px 0px;">Danh sách sinh viên</h1>

    <p style="<?php echo isset($_SESSION['deleteLog']) ? "margin: 0px 0px 10px 0px;" : "display: none;" ?>">
      <?php
      echo $_SESSION['deleteLog'];
      unset($_SESSION['deleteLog']);
      ?>
    </p>

    <div>
      <table id='customers'>
        <?php
        echo "<tr>
              <th>STT</th>
              <th>MSSV</th>
              <th>Họ Tên</th>
              <th>Ngày Sinh</th>
              <th>Giới Tính</th>
              <th>CCCD</th>
              <th>SĐT</th>
              <th>Nơi Sinh</th>
              <th>Địa chỉ</th>
              <th colspan='2'></th>
            </tr>";

        $db = new Database();
        $sql = "SELECT * FROM `sinh_vien`";
        $result = $db->getAll($sql);

        foreach ($result as $k => $row) {
          echo "<tr>
                <td>".($k + 1)."</td>
                <td>{$row['mssv']}</td>
                <td>{$row['ho_ten']}</td>
                <td>".date("d-m-Y", strtotime($row['ngay_sinh']))."</td>
                <td>".($row['gioi_tinh'] == '0' ? 'Nam' : 'Nữ')."</td>
                <td>{$row['cccd']}</td>
                <td>{$row['sdt']}</td>
                <td>{$row['noi_sinh']}</td>
                <td>{$row['dia_chi']}</td>
                <td><a href='updatesv.php?mssv={$row['mssv']}'>Sửa</a></td>
                <td>
                    <a href='deletesv.php?mssv={$row['mssv']}'
                      onclick=\"return confirm('Bạn có chắc muốn xóa sinh viên {$row['ho_ten']}({$row['mssv']})?')\">
                      Xóa
                    </a>
                </td>
            </tr>
            ";
        }
        ?>
      </table>
    </div>
  </div>
</body>

</html>