<?php
session_start();
require_once __DIR__ . '/connection.php';

// If already logged in as delivery, go to dashboard
if (!empty($_SESSION['deliveryperson_id'])) {
    header('Location: deliveryDashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } else {
        // Query: SELECT `id`, `deliveryperson_name`, `number`, `email`, `username`, `password`, `pincode` FROM `deliveryPerson`
        $sql = 'SELECT id, deliveryperson_name, number, email, username, password, pincode FROM deliveryPerson WHERE username = ? LIMIT 1';
        if ($stmt = $con->prepare($sql)) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result ? $result->fetch_assoc() : null;
            $stmt->close();

            if ($user) {
                $storedPassword = (string)($user['password'] ?? '');

                $isValid = false;
                // If passwords stored as hashes, verify with password_verify; else fallback to plain match
                if (preg_match('/^\$2y\$|^\$argon2|^\$2a\$/', $storedPassword)) {
                    $isValid = password_verify($password, $storedPassword);
                } else {
                    $isValid = hash_equals($storedPassword, $password);
                }

                if ($isValid) {
                    $_SESSION['deliveryperson_id'] = (int)$user['id'];
                    $_SESSION['deliveryperson_name'] = $user['deliveryperson_name'];
                    $_SESSION['deliveryperson_pincode'] = $user['pincode'];
                    header('Location: deliveryDashboard.php');
                    exit;
                }
            }

            $error = 'Invalid username or password.';
        } else {
            $error = 'Failed to prepare login query.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Delivery Partner Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f6f7f9; }
    .login-wrapper { max-width: 420px; margin: 60px auto; }
    .card { border: 0; border-radius: 18px; box-shadow: 0 10px 28px rgba(0,0,0,0.08); }
    .brand { font-weight: 800; color: #2E7D32; }
    .btn-success { background-color: #2E7D32; border-color: #2E7D32; }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <div class="text-center mb-3">
      <h2 class="brand">Delivery Partner</h2>
      <p class="text-muted">Sign in to continue</p>
    </div>
    <div class="card p-4">
      <?php if ($error): ?>
        <div class="alert alert-danger py-2" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>
      <form method="post" action="">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" placeholder="Enter username" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Login</button>
        <a href="choose-login.php" class="btn btn-link w-100 mt-2">Back</a>
      </form>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

