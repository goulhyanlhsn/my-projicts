<?php
include 'config.php';
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $stmt = $pdo->prepare("INSERT INTO customers (name,phone,email) VALUES (?,?,?)");
    $stmt->execute([$name,$phone,$email]);
    header('Location: customers.php');
    exit;
}

$customers = $pdo->query("SELECT * FROM customers ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'header.php'; ?>
<h2 class="mb-4">العملاء</h2>

<button class="btn btn-success mb-3" data-bs-toggle="collapse" data-bs-target="#addCustomer">إضافة عميل</button>
<div class="collapse mb-4" id="addCustomer">
    <form method="post" class="card card-body">
        <input type="hidden" name="add" value="1">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">الاسم</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">الهاتف</label>
                <input type="text" class="form-control" name="phone">
            </div>
            <div class="col-md-4">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" class="form-control" name="email">
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3">حفظ</button>
    </form>
</div>

<table class="table table-hover">
    <thead><tr><th>#</th><th>الاسم</th><th>الهاتف</th><th>البريد</th><th>التاريخ</th></tr></thead>
    <tbody>
        <?php foreach($customers as $c): ?>
            <tr>
                <td><?php echo $c['id']; ?></td>
                <td><?php echo htmlspecialchars($c['name']); ?></td>
                <td><?php echo htmlspecialchars($c['phone']); ?></td>
                <td><?php echo htmlspecialchars($c['email']); ?></td>
                <td><?php echo $c['created_at']; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>
