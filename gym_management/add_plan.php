<?php
require_once 'config/config.php';
requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $duration = (int)$_POST['duration'];
    $price = (float)$_POST['price'];

    if (empty($name) || $duration <= 0 || $price < 0) {
        $error = "Please fill all fields correctly.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO plans (name, duration_months, price) VALUES (?, ?, ?)");
        if ($stmt->execute([$name, $duration, $price])) {
            header("Location: plans.php");
            exit;
        } else {
            $error = "Failed to add plan.";
        }
    }
}

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Add New Plan</h2>
    <a href="plans.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card max-w-500" style="max-width: 500px;">
    <div class="card-body">
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Plan Name</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Premium Yearly">
            </div>
            <div class="mb-3">
                <label class="form-label">Duration (Months)</label>
                <input type="number" name="duration" class="form-control" required min="1" placeholder="e.g. 12">
            </div>
            <div class="mb-4">
                <label class="form-label">Price ($)</label>
                <input type="number" name="price" class="form-control" required min="0" step="0.01" placeholder="e.g. 199.99">
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Save Plan</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
