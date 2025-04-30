
<!-- This code generates the base URL for the website by combining the protocol, domain name, and directory path -->
<?php
    $rootFolder = basename($_SERVER['DOCUMENT_ROOT']);
    $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . str_replace('/pages', '', dirname($_SERVER['SCRIPT_NAME']));
    
    //  Define body class //
    $bodyClass = '';

?>
<!-- This code generates the base URL for the website by combining the protocol, domain name, and directory path -->

<!-- This code is useful for internal styles  -->
<?php ob_start(); ?>



<?php $styles = ob_get_clean(); ?>
<!-- This code is useful for internal styles  -->

<!-- This code is useful for content -->
<?php ob_start(); ?>
	
            <div class="page error-bg">
                <!-- Start::error-page -->
                <div class="error-page">
                    <div class="container">
                        <div class="my-auto">
                            <div class="row align-items-center justify-content-center h-100">
                                <div class="col-xl-8 col-lg-5 col-md-6 col-12 text-center my-3">
                                    <p class="error-text mb-4 text-fixed-white">401</p>
                                    <p class="fs-23 fw-medium mb-2 text-fixed-white">Whoops, this page seems to be missing!</p>
                                    <p class="fs-16 text-fixed-white mb-5 op-6">The page you're trying to reach may have been removed, relocated, or doesn't exist.</p>
                                    <a href="index.php" class="btn btn-warning"><i class="ri-arrow-left-line align-middle me-1 d-inline-block lh-1"></i>Back To Home</a>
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
	


<?php $scripts = ob_get_clean(); ?>
<!-- This code is useful for internal scripts  -->

<!-- This code use for render base file -->
<?php include 'layouts/custom-base.php'; ?>
<!-- This code use for render base file -->
