<?php
class Menu {
  private $db;
  public function __construct(PDO $pdo) { $this->db = $pdo; }
  public function all() { return $this->db->query("SELECT * FROM menu_items ORDER BY id DESC")->fetchAll(); }
  public function create($name, $price) { $stmt = $this->db->prepare("INSERT INTO menu_items (name, price) VALUES (?, ?)"); $stmt->execute([$name, $price]); }
}
