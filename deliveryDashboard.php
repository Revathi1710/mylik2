<?php
session_start();
if (empty($_SESSION['deliveryperson_id'])) {
    header('Location: deliveryLogin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Delivery Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Welcome, <?php echo htmlspecialchars($_SESSION['deliveryperson_name'] ?? 'Partner', ENT_QUOTES, 'UTF-8'); ?></h3>
      <div>
        <a href="deliveryLogout.php" class="btn btn-outline-danger btn-sm">Logout</a>
      </div>
    </div>

    <div class="alert alert-success">You are logged in. Your service pincode: <strong><?php echo htmlspecialchars($_SESSION['deliveryperson_pincode'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></strong></div>

    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <p class="text-muted mb-0">This is a placeholder dashboard. Integrate assignments, earnings, and route details here.</p>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

