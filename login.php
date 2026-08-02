<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once "includes/header.php";
include_once "includes/functions.php";
include_once "includes/db.php";

if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        redirect('admin/dashboard.php');
    } else {
        redirect('index.php');
    }
}

// Validation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = sanitize($_POST['email'] ?? '');
    $password = sanitize($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {

        setMessage('danger', 'Please enter your email and password');

    } else {

        $user = login($conn, $email, $password);

        if (!empty($user)) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            if ($user['role'] == 'admin') {
                redirect('admin/dashboard.php');
            } else {
                redirect('index.php');
            }

        } else {

            setMessage('danger', 'Invalid email or password');

        }
    }
}

?>

<div class="container d-flex align-items-center justify-content-center" style="min-height: 75vh;">
    <div class="col-md-5 col-lg-4">

        <?php displayMessage(); ?>

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="card-header bg-dark text-white text-center py-4">
                <h3 class="fw-bold mb-1" style=""> Login</h3>
                <p class="text-muted small mb-0"> Welcome back to </p>
            </div>

            <div class="card-body p-4 p-md-5 bg-white">
                <form action="login.php" method="POST">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-secondary">Email</label>
                        <input type="email" class="form-control form-control-lg bg-light border-0" name="email" id="email" placeholder="name@example.com" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold text-secondary">Password</label>
                        <input type="password" class="form-control form-control-lg bg-light border-0" name="password" id="password" placeholder="****" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning btn-lg fw-bold text-dark py-3 shadow-sm">
                            Login
                        </button>
                    </div>

                </form>
            </div>

            <div class="card-footer bg-light text-center py-3 border-0">
                <p class="mb-0 text-muted">
                     Don't have an account?
                    <a href="register.php" class="text-warning fw-bold text-decoration-none">
                         Create New Account
                    </a>
                </p>
            </div>

        </div>

    </div>
</div>

<?php
include_once "includes/footer.php";
?>