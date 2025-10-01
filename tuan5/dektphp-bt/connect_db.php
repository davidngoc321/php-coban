<?php
require_once "config.php";

class Database {
  private $connect;

  public function __construct() {
    try {
      $options = [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8;", // hỗ trợ tviet
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // hỗ trợ bắt lỗi
      ];
      $dsn_template = "%s:host=%s;port=%s;dbname=%s";
      $dsn = sprintf($dsn_template, "mysql", DB_HOST, "3306", DB_NAME);
      $this->connect = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);
    } catch (Exception $ex) {
      $this->writeErrorLog($ex);
      exit();
    }
  }

  public function writeErrorLog(Exception $ex) {
    $log_message = "Lỗi: ".$ex->getMessage()."\n";
    error_log($log_message, 0);
  }

  public function getAll(string $sql, array $params = []) {
    try {
      $stm = $this->connect->prepare($sql); // bước chuẩn bị
      $stm->execute($params); // thực thi sql
      return $stm->fetchAll(PDO::FETCH_ASSOC); // lấy data trả về mảng kết hợp
    } catch (PDOException $ex) {
      $this->writeErrorLog($ex);
      return false;
    }
  }

  public function getOne(string $sql, array $params = []) {
    try {
      $stm = $this->connect->prepare($sql);
      $stm->execute($params);
      return $stm->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
      $this->writeErrorLog($ex);
      return false;
    }
  }

  public function query(string $sql, array $params = []) {
    try {
      $stm = $this->connect->prepare($sql);
      return $stm->execute($params);
    } catch (PDOException $ex) {
      $this->writeErrorLog($ex);
      return false;
    }
  }
}