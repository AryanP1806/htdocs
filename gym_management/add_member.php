<?php
require_once 'config/config.php';
requireLogin();

$error = '';
$plans = $pdo->query("SELECT * FROM plans")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $plan_id = (int)$_POST['plan_id'];
    $join_date = $_POST['join_date'];
    $status = $_POST['status'];

    if (empty($first_name) || empty($last_name) || empty($phone) || empty($join_date)) {
        $error = "Please fill all required fields.";
    } else {
        // If plan_id is 0 (None), insert NULL into database
        $plan_id_val = $plan_id > 0 ? $plan_id : null;
        
        $stmt = $pdo->prepare("INSERT INTO members (first_name, last_name, email, phone, plan_id, join_date, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        try {
            if ($stmt->execute([$first_name, $last_name, $email, $phone, $plan_id_val, $join_date, $status])) {
                header("Location: members.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Error adding member. Email might already exist.";
        }
    }
}

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Add New Member</h2>
    <a href="members.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">First Name *</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name *</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone *</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <label class="form-label">Membership Plan</label>
                    <select name="plan_id" class="form-select">
                        <option value="0">None</option>
                        <?php foreach($plans as $plan): ?>
                            <option value="<?php echo $plan['id']; ?>"><?php echo htmlspecialchars($plan['name']); ?> ($<?php echo number_format($plan['price'], 2); ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Join Date *</label>
                    <input type="date" name="join_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Save Member</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
