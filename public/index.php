<?php
$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Menu.php';
require __DIR__ . '/../src/Order.php';
$db = new Database($config);
$pdo = $db->pdo();
$menu = new Menu($pdo);
$order = new Order($pdo);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['new_item'])) { $menu->create($_POST['name'], $_POST['price']); }
  elseif (isset($_POST['new_order'])) { $order->create($_POST['item_id'], $_POST['qty']); }
  header("Location: /"); exit;
}
$items = $menu->all();
$total = $order->todayTotal();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Restaurant Billing</title></head><body>
<h1>Restaurant Billing</h1>
<h3>Today's Sales: ₦<?php echo number_format($total, 2); ?></h3>
<form method="post"><input type="hidden" name="new_item" value="1"><label>Name<input name="name" required></label><label>Price<input name="price" type="number" step="0.01" required></label><button>Save</button></form>
<form method="post"><input type="hidden" name="new_order" value="1"><label>Item<select name="item_id"><?php foreach($items as $it): ?><option value="<?php echo $it['id']; ?>"><?php echo htmlspecialchars($it['name']); ?> — ₦<?php echo $it['price']; ?></option><?php endforeach; ?></select></label><label>Qty<input type="number" name="qty" min="1" value="1"></label><button>Add Order</button></form>
</body></html>
