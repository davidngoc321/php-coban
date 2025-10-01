<?php
require_once "../connect_db.php";

session_start();

if (!isset($_SESSION['admin']))
  header("location:login.php");

$db = new Database();
$sql = "DELETE FROM `sinh_vien` WHERE `mssv` = :mssv";
$_SESSION['deleteLog'] = $db->query($sql, $_GET) ? 'Xoá sinh viên thành công' : 'Lỗi khi xoá sinh viên';
header('Location:index.php');