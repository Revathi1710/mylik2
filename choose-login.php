<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Choose Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    .container-max {
      max-width: 960px;
    }
    .brand-title {
      font-weight: 800;
      letter-spacing: 0.3px;
    }
    .login-card {
      border: none;
      border-radius: 18px;
      box-shadow: 0 8px 28px rgba(0,0,0,0.08);
      transition: transform .2s ease, box-shadow .2s ease;
    }
    .login-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 14px 40px rgba(0,0,0,0.12);
    }
    .accent {
      color: #2E7D32;
    }
    .btn-cta {
      padding: 10px 16px;
      border-radius: 10px;
    }
    .icon-badge {
      width: 56px;
      height: 56px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 14px;
      background: #e8f5e9;
      color: #2E7D32;
      font-size: 26px;
    }
  </style>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    body, button, input, textarea {
      font-family: 'Poppins', system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
    }
  </style>
  <link rel="icon" href="data:,">
</head>
<body>
  <div class="container container-max py-5">
    <div class="text-center mb-4">
      <h1 class="brand-title">Welcome to <span class="accent">YourApp</span></h1>
      <p class="text-muted mb-0">Choose how you want to sign in</p>
    </div>

    <div class="row g-4 mt-2">
      <div class="col-md-6">
        <div class="card login-card h-100">
          <div class="card-body p-4 d-flex flex-column">
            <div class="icon-badge mb-3">🛒</div>
            <h4 class="card-title mb-2">Customer</h4>
            <p class="text-muted mb-4">Shop your essentials and manage your orders.</p>
            <div class="mt-auto">
              <a href="login.php" class="btn btn-success btn-cta w-100">Customer Login</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card login-card h-100">
          <div class="card-body p-4 d-flex flex-column">
            <div class="icon-badge mb-3">🚚</div>
            <h4 class="card-title mb-2">Delivery Partner</h4>
            <p class="text-muted mb-4">Deliver orders in your area and track assignments.</p>
            <div class="mt-auto">
              <a href="deliveryLogin.php" class="btn btn-outline-success btn-cta w-100">Delivery Person Login</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-5 small text-muted">
      <span>Need help? Contact support</span>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>/* no-op */</script>
  </body>
  </html>

