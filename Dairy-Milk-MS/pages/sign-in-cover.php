

<?php
include 'dbconnect.php';
session_start();

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: index3.php");
    exit();
}

$rootFolder = basename($_SERVER['DOCUMENT_ROOT']);
$baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . str_replace('/pages', '', dirname($_SERVER['SCRIPT_NAME']));

$bodyClass = 'bg-white';
?>

<?php ob_start(); ?>
<?php $styles = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="row authentication authentication-cover-main mx-0">
    <div class="col-xxl-6 col-xl-7">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-xxl-6 col-xl-9 col-lg-6 col-md-6 col-sm-8 col-12">
                <div class="card custom-card my-5 auth-circle">
                    <div class="card-body p-sm-5 p-4 m-1 m-sm-0">
                        <p class="h4 mb-2 fw-semibold">Admin Sign In</p>
                        <p class="mb-4 text-muted">Login to your admin account</p>
                        <form action="admin_login_process.php" method="POST">
    <div class="row gy-3">
        <div class="col-xl-12">
            <label for="signin-email" class="form-label text-default">Email</label>
            <input type="email" class="form-control" id="signin-email" name="email" placeholder="Enter Email" required>
        </div>
        <div class="col-xl-12 mb-2">
        <label for="signin-password" class="form-label text-default d-block">
   Password
   <a href="<?php echo $baseUrl; ?>/pages/index3.php" class="float-end link-danger op-5 fw-medium fs-12">
   Forget password?
</a>

</label>
            <div class="position-relative">
                <input type="password" class="form-control" id="signin-password" name="password" placeholder="Password" required>
                <a href="javascript:void(0);" class="show-password-button text-muted" onclick="createpassword('signin-password',this)" id="button-addon2">
                    <i class="ri-eye-off-line align-middle"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="d-grid mt-4">
        <button type="submit" class="btn btn-lg btn-primary">Sign In</button>
    </div>
</form>

                        <div class="text-center">
                            <p class="text-muted mt-3 mb-0">Don't have an account? <a href="sign-up-cover.php" class="text-primary">Sign Up</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xxl-6 col-xl-5 col-lg-12 d-xl-block d-none px-0">
        <div class="authentication-cover overflow-hidden">
            <div class="authentication-cover-logo"></div>
            <div class="d-flex align-items-center justify-content-center p-3 rounded m-5">
                <div class="p-3">
                    <a href="index.php">
                        <img src="<?php echo $baseUrl; ?>/assets/images/brand-logos/natura1l.png" alt="" class="authentication-brand toggle-dark">
                    </a>
                    <h2 class="text-fixed-white lh-base fw-semibold mt-4">DMMS</h2>
                    <p class="mb-0 fs-16 lh-base text-fixed-white op-8">Welcome To Our Website  Dairy Milk Management System.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
<script src="<?php echo $baseUrl; ?>/assets/js/show-password.js"></script>
<?php $scripts = ob_get_clean(); ?>

<?php include 'layouts/custom-base.php'; ?>
