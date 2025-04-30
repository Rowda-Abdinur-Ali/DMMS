
<?php
// pages/create-password.php
session_start();
// If you want to pre-fill the user’s name/email, you could store them in session
if (!isset($_SESSION['admin_id'])) {
    header('Location: sign-in-cover.php');
    exit();
}

// build base URL
$rootFolder = basename($_SERVER['DOCUMENT_ROOT']);
$baseUrl = (isset($_SERVER['HTTPS'])&&$_SERVER['HTTPS']==='on'?'https://':'http://')
         . $_SERVER['HTTP_HOST']
         . str_replace('/pages', '', dirname($_SERVER['SCRIPT_NAME']));
?>
<?php ob_start(); ?>
<!-- any page-specific CSS -->
<?php $styles = ob_get_clean(); ?>

<?php ob_start(); ?>
<div class="row authentication authentication-cover-main mx-0">
  <div class="col-xxl-6 col-xl-7">
    <div class="row justify-content-center align-items-center h-100">
      <div class="col-xxl-6 col-xl-9 col-lg-6 col-md-6 col-sm-8 col-12">
        <div class="card custom-card my-5 auth-circle">
          <div class="card-body p-sm-5 p-4 m-1 m-sm-0">
            <p class="h4 fw-semibold mb-2">Create Password</p>
            <p class="mb-4 text-muted fw-normal">
              Hi <?php echo htmlspecialchars($_SESSION['admin_name'] ?? ''); ?>!
            </p>
            <form action="create_password_process.php" method="POST">
    <div class="row gy-3">
        <div class="col-xl-12">
            <label for="password" class="form-label text-default">New Password</label>
            <div class="position-relative">
                <input type="password" class="form-control" id="password" name="password" placeholder="New password" required>
                <a href="javascript:void(0);" class="show-password-button text-muted" onclick="createpassword('password', this)">
                    <i class="ri-eye-off-line align-middle"></i>
                </a>
            </div>
        </div>

        <div class="col-xl-12">
            <label for="confirm_password" class="form-label text-default">Confirm Password</label>
            <div class="position-relative">
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm password" required>
                <a href="javascript:void(0);" class="show-password-button text-muted" onclick="createpassword('confirm_password', this)">
                    <i class="ri-eye-off-line align-middle"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="d-grid mt-4">
        <button type="submit" class="btn btn-lg btn-primary">Update Password</button>
    </div>
</form>

            <div class="text-center mt-3">
              <p class="text-muted mb-0">
                Back to sign in? <a href="sign-in-cover.php" class="text-primary">Click Here</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xxl-6 col-xl-5 d-none d-xl-block px-0">
    <div class="authentication-cover overflow-hidden">
      <div class="authentication-cover-logo"></div>
      <div class="d-flex align-items-center justify-content-center p-3 rounded m-5">
        <div class="p-3">
          <a href="index.php">
            <img src="<?php echo $baseUrl; ?>/assets/images/brand-logos/toggle-dark.png"
                 alt="" class="authentication-brand toggle-dark">
          </a>
          <h2 class="text-fixed-white lh-base fw-semibold mt-4">Join the Revolution</h2>
          <p class="mb-0 fs-16 lh-base text-fixed-white op-8">
            Be part of something extraordinary. Sign up now and unlock exclusive benefits.
          </p>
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
