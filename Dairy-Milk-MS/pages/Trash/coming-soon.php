
<!-- This code generates the base URL for the website by combining the protocol, domain name, and directory path -->
<?php
    $rootFolder = basename($_SERVER['DOCUMENT_ROOT']);
    $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . str_replace('/pages', '', dirname($_SERVER['SCRIPT_NAME']));
    
    //  Define body class //
    $bodyClass = 'coming-soon-main';

?>
<!-- This code generates the base URL for the website by combining the protocol, domain name, and directory path -->

<!-- This code is useful for internal styles  -->
<?php ob_start(); ?>



<?php $styles = ob_get_clean(); ?>
<!-- This code is useful for internal styles  -->

<!-- This code is useful for content -->
<?php ob_start(); ?>
        
            <div class="row authentication coming-soon justify-content-center g-0 my-auto">
                <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-6 col-sm-7 col-11 my-auto">
                    <div class="authentication-cover mt-3">
                        <div class="aunthentication-cover-content text-center bg-white rounded">
                            <div class="row justify-content-center align-items-center mx-0 g-0">
                                <div class="col-xxl-10 col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
                                    <div>
                                        <div class="mb-4">
                                            <a href="index.php">
                                                <img src="<?php echo $baseUrl; ?>/assets/images/brand-logos/toggle-logo.png" alt="" class="authentication-brand">
                                            </a>
                                        </div>
                                        <h4 class="mb-3 fw-semibold">We're Launching Soon!</h4>
                                        <p class="mb-5 text-muted px-2">Get ready for something amazing! A whole new experience is coming your way, and we can't wait to share it with you.</p>
                                        <div class="input-group mb-5">
                                            <input type="email" class="form-control form-control-lg" placeholder="Enter your email" aria-label="Enter your email" aria-describedby="button-addon2">
                                            <button class="btn btn-primary btn-lg" type="button" id="button-addon2">Join Now</button>
                                        </div>
                                        <div class="d-flex gap-3 flex-wrap mt-4 mb-0 gy-xxl-0 gy-3 justify-content-center pt-2" id="timer">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<?php $content = ob_get_clean(); ?>
<!-- This code is useful for content -->

<!-- This code is useful for internal scripts  -->
<?php ob_start(); ?>
	
        <!-- Internal Coming Soon JS -->
        <script src="<?php echo $baseUrl; ?>/assets/js/coming-soon.js"></script>

<?php $scripts = ob_get_clean(); ?>
<!-- This code is useful for internal scripts  -->

<!-- This code use for render base file -->
<?php include 'layouts/custom-base.php'; ?>
<!-- This code use for render base file -->
