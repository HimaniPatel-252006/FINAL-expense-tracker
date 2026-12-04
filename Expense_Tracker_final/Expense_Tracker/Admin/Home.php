<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>

    <div class="d-flex align-items-center justify-content-center vh-100" style="background-color: #f5f7fb;">
        <div class="container" style="max-width: 850px;">
            
            <div class="text-center mb-5">
                <h1 style="color: #1557a6; font-weight: bold;">Expense Tracker</h1>
                <p class="text-muted fs-5">Please select your portal to continue</p>
            </div>

            <div class="row g-4">
              
                <div class="col-md-6">
                    <div class="bg-white border rounded-3 p-5 text-center h-100 shadow-sm d-flex flex-column justify-content-between">
                        <div>
                            <div class="mb-3">
                                <i class="bi bi-shield-lock-fill text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h3 class="fw-bold" style="color: #0d47a1;">Admin</h3>
                            <p class="text-muted mt-2">
                                Access administrative tools, user management, category settings, and overall system reports.
                            </p>
                        </div>
                        <div class="mt-4">
                            <a href="AdminLogin.php" class="btn btn-primary w-100 py-2 fw-semibold" style="background-color: #0d47a1; border-color: #0d47a1;">
                                Admin Portal
                            </a>
                        </div>
                    </div>
                </div>

              
                <div class="col-md-6">
                    <div class="bg-white border rounded-3 p-5 text-center h-100 shadow-sm d-flex flex-column justify-content-between">
                        <div>
                            <div class="mb-3">
                                <i class="bi bi-person-circle text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h3 class="fw-bold" style="color: #1557a6;">User</h3>
                            <p class="text-muted mt-2">
                                Log in or register to track your daily expenses, view budgets, and manage your account.
                            </p>
                        </div>
                        <div class="mt-4">
                            <a href="UserLogin.php" class="btn btn-primary w-100 py-2 fw-semibold" style="background-color: #1557a6; border-color: #1557a6;">
                                User Portal
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>