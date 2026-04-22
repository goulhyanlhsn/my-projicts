<?php
include 'config.php';
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }

// Handle new order submission
if(isset($_POST['add'])){
    $customer_id = $_POST['customer_id'];
    $description = $_POST['description'];
    $stmt = $pdo->prepare("INSERT INTO orders (customer_id, description) VALUES (?, ?)");
    $stmt->execute([$customer_id, $description]);
    header('Location: orders.php');
    exit;
}

// Handle status update
if(isset($_GET['done'])){
    $id = $_GET['done'];
    $pdo->prepare("UPDATE orders SET status='completed' WHERE id=?")->execute([$id]);
    header('Location: orders.php');
    exit;
}

$orders = $pdo->query("SELECT o.*, c.name customer FROM orders o LEFT JOIN customers c ON c.id=o.customer_id ORDER BY o.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$customers = $pdo->query("SELECT * FROM customers ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'header.php'; ?>
<h2 class="mb-4">الطلبات</h2>

<button class="btn btn-success mb-3" data-bs-toggle="collapse" data-bs-target="#addForm">إضافة طلب</button>
<div class="collapse mb-4" id="addForm">
    <form method="post" class="card card-body">
        <input type="hidden" name="add" value="1">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">العميل</label>
                <select class="form-select" name="customer_id" required>
                    <?php foreach($customers as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label">وصف الطلب</label>
                <input type="text" class="form-control" name="description" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3">حفظ</button>
    </form>
</div>

<table class="table table-hover">
    <thead><tr><th>#</th><th>العميل</th><th>الوصف</th><th>الحالة</th><th>التاريخ</th><th></th></tr></thead>
    <tbody>
        <?php foreach($orders as $o): ?>
            <tr>
                <td><?php echo $o['id']; ?></td>
                <td><?php echo htmlspecialchars($o['customer']); ?></td>
                <td><?php echo htmlspecialchars($o['description']); ?></td>
                <td><?php echo $o['status']=='completed' ? 'مكتمل' : 'قيد التنفيذ'; ?></td>
                <td><?php echo $o['created_at']; ?></td>
                <td>
                    <?php if($o['status']!='completed'): ?>
                        <a href="orders.php?done=<?php echo $o['id']; ?>" class="btn btn-sm btn-success">تم</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
