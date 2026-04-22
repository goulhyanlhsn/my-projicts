<?php 
include 'config.php'; 
if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }

// fetch quick stats
$orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
?>

<?php include 'header.php'; ?>

<h1 class="mb-4">نظرة عامة</h1>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card text-bg-primary">
            <div class="card-body">
                <h5 class="card-title">إجمالي الطلبات</h5>
                <p class="display-6"><?php echo $orders; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-bg-success">
            <div class="card-body">
                <h5 class="card-title">عدد العملاء</h5>
                <p class="display-6"><?php echo $customers; ?></p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
