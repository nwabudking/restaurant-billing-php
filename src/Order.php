<?php
class Order {
  private $db;
  public function __construct(PDO $pdo) { $this->db = $pdo; }
  public function create($item_id, $qty) { $stmt = $this->db->prepare("INSERT INTO orders (item_id, qty) VALUES (?, ?)"); $stmt->execute([$item_id, $qty]); }
  public function todayTotal() {
    $stmt = $this->db->query("SELECT SUM(m.price * o.qty) AS total FROM orders o JOIN menu_items m ON m.id = o.item_id WHERE DATE(o.created_at) = CURDATE()");
    $row = $stmt->fetch(); return $row['total'] ?? 0;
  }
}
