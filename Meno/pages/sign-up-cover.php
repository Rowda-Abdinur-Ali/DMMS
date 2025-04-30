
<!-- This code generates the base URL for the website by combining the protocol, domain name, and directory path -->
<?php
    $rootFolder = basename($_SERVER['DOCUMENT_ROOT']);
    $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . str_replace('/pages', '', dirname($_SERVER['SCRIPT_NAME']));
    
    //  Define body class //
    $bodyClass = 'bg-white';

?>
<!-- This code generates the base URL for the website by combining the protocol, domain name, and directory path -->

<!-- This code is useful for internal styles  -->
<?php ob_start(); ?>



<?php $styles = ob_get_clean(); ?>
<!-- This code is useful for internal styles  -->

<!-- This code is useful for content -->
<?php ob_start(); ?>
	
            <div class="row authentication authentication-cover-main mx-0">
                <div class="col-xxl-6 col-xl-7">
                    <div class="row justify-content-center align-items-center h-100">
                        <div class="col-xxl-6 col-xl-9 col-lg-6 col-md-6 col-sm-8 col-12">
                            <div class="card custom-card my-5 auth-circle">
                                <div class="card-body p-sm-5 p-4 m-1 m-sm-0">
                                    <p class="h4 mb-2 fw-semibold">Sign Up</p>
                                    <p class="mb-4 text-muted">Join now by setting up a free account!</p>
                                    <div class="row gy-3">
                                        <div class="col-xl-12">
                                            <label for="signup-firstname" class="form-label text-default">Email Address</label>
                                            <input type="email" class="form-control" id="signup-firstname" placeholder="Enter Email ID">
                                        </div>
                                        <div class="col-xl-12">
                                            <label for="signup-password" class="form-label text-default">Password</label>
                                            <div class="position-relative">
                                                <input type="password" class="form-control" id="signup-password" placeholder="Password">
                                                <a href="javascript:void(0);" class="show-password-button text-muted" onclick="createpassword('signup-password',this)"  id="button-addon2"><i class="ri-eye-off-line align-middle"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center my-4 authentication-barrier">
                                        <span class="text-muted fs-11">Or Join With</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-center gap-2 mb-3 flex-wrap">
                                        <button class="btn btn-icon btn-orange-light lh-1">
                                            <i class="ri-google-line fs-17 align-middle icon-custom"></i>
                                        </button>
                                        <button class="btn btn-icon btn-info-light">
                                            <i class="ri-facebook-line fs-17 align-middle icon-custom"></i>
                                        </button>
                                        <button class="btn btn-icon btn-pink-light">
                                            <i class="ri-twitter-x-line fs-17 align-middle icon-custom"></i>
                                        </button>
                                    </div>
                                    <div class="d-grid mt-4">
                                        <a href="index.php" class="btn btn-primary">Create Account</a>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-muted mt-3 mb-0">Already have an account? <a href="sign-in-basic.php" class="text-primary">Sign In</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-6 col-xl-5 col-lg-12 d-xl-block d-none px-0">
                    <div class="authentication-cover overflow-hidden">
                        <div class="authentication-cover-logo"> 
                        </div>
                        <div class="d-flex align-items-center justify-content-center p-3 rounded m-5">
                            <div class="p-3">
                                <a href="index.php"> 
                                    <img src="<?php echo $baseUrl; ?>/assets/images/brand-logos/toggle-dark.png" alt="" class="authentication-brand toggle-dark"> 
                                </a> 
                                <h2 class="text-fixed-white lh-base fw-semibold mt-4">Join the Revolution</h2>
                                <p class="mb-0 fs-16 lh-base text-fixed-white op-8">Be part of something extraordinary. Sign up now and unlock a world of opportunities, new experiences, and exclusive benefits.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<?php $content = ob_get_clean(); ?>
<!-- This code is useful for content -->

<!-- This code is useful for internal scripts  -->
<?php ob_start(); ?>
	
        <!-- Show Password JS -->
        <script src="<?php echo $baseUrl; ?>/assets/js/show-password.js"></script>

<?php $scripts = ob_get_clean(); ?>
<!-- This code is useful for internal scripts  -->

<!-- This code use for render base file -->
<?php include 'layouts/custom-base.php'; ?>
<!-- This code use for render base file -->
