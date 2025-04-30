
<!-- This code generates the base URL for the website by combining the protocol, domain name, and directory path -->
<?php
    $rootFolder = basename($_SERVER['DOCUMENT_ROOT']);
    $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . str_replace('/pages', '', dirname($_SERVER['SCRIPT_NAME']));
?>
<!-- This code generates the base URL for the website by combining the protocol, domain name, and directory path -->

<!-- This code is useful for internal styles  -->
<?php ob_start(); ?>



<?php $styles = ob_get_clean(); ?>
<!-- This code is useful for internal styles  -->

<!-- This code is useful for content -->
<?php ob_start(); ?>
	
                    <!-- Page Header -->
                    <div class="my-4 page-header-breadcrumb d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h1 class="page-title fw-medium fs-18 mb-2">Ribbons</h1>
                            <div class="">
                                <nav>
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item"><a href="javascript:void(0);">Advanced UI</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Ribbons</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <div class="d-flex gap-2">
                                <div class="position-relative">
                                    <button class="btn btn-primary btn-wave" type="button"
                                        id="dropdownMenuClickableInside" data-bs-toggle="dropdown"
                                        data-bs-auto-close="outside" aria-expanded="false">
                                        Filter By <i class="ri-arrow-down-s-fill ms-1"></i>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuClickableInside">
                                        <li><a class="dropdown-item" href="javascript:void(0);">Today</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Yesterday</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Last 7 Days</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Last 30 Days</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Last 6 Months</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Last Year</a></li>
                                    </ul>
                                </div>
                                <button class="btn btn-secondary btn-icon btn-wave" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Download">
                                    <i class="ti ti-download"></i>
                                </button>
                                <button class="btn btn-success btn-icon btn-wave" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Share">
                                    <i class="ti ti-share-3"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Page Header Close -->

                    <!-- Start::row-1 -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        Ribbon Style1
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row gy-3">
                                        <div class="col-xl-6">
                                            <div class="card custom-card shadow-none mb-0 ribbon-card">
                                                <div class="card-body p-4">
                                                    <div class="ribbon ribbon-primary ribbon-top-left"><span>ribbon</span></div>
                                                    <div class="card-subtitle fw-semibold mb-2 text-end">Top Left Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="card custom-card shadow-none mb-0 ribbon-card">
                                                <div class="card-body p-4">
                                                    <div class="ribbon ribbon-secondary ribbon-top-right"><span>ribbon</span></div>
                                                    <div class="card-subtitle fw-semibold mb-2 text-start">Top Right Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="card custom-card shadow-none mb-0 ribbon-card">
                                                <div class="card-body p-4">
                                                    <div class="ribbon ribbon-success ribbon-bottom-left"><span>ribbon</span></div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span>
                                                    <div class="card-subtitle fw-semibold mt-2 text-end">Bottom Left Ribbon</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="card custom-card shadow-none mb-0 ribbon-card">
                                                <div class="card-body p-4">
                                                    <div class="ribbon ribbon-orange ribbon-bottom-right"><span>ribbon</span></div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span>
                                                    <div class="card-subtitle fw-semibold mt-2 text-start">Bottom Right Ribbon</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        Ribbon Style2
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    <div class="row gy-3">
                                        <div class="col-xl-6">
                                            <div class="card custom-card shadow-none mb-0">
                                                <div class="card-body p-4">
                                                    <div class="ribbon-2 ribbon-primary ribbon-left">Congratulations</div>
                                                    <span class="d-block pt-4">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span>
                                                    <div class="card-subtitle fw-semibold mt-2 text-end">Left Ribbon</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="card custom-card shadow-none mb-0">
                                                <div class="card-body p-4">
                                                    <div class="ribbon-2 ribbon-success ribbon-right">Congratulations</div>
                                                    <span class="d-block pt-4">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span>
                                                    <div class="card-subtitle fw-semibold mt-2 text-start">Right Ribbon</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-2 -->

                    <!-- Start:: row-3 -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        Ribbon Style3
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    <div class="row gy-3">
                                        <div class="col-xl-3">
                                            <div class="card custom-card mb-0">
                                                <div class="card-body p-4">
                                                    <span class="ribbon-3 top-left ribbon-success">
                                                        <span><i class="fe fe-zap"></i></span>
                                                    </span>
                                                    <div class="card-subtitle fw-semibold mb-2 text-end">Top Left Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3">
                                            <div class="card custom-card mb-0">
                                                <div class="card-body p-4">
                                                    <span class="ribbon-3 top-right ribbon-secondary">
                                                        <span><i class="fe fe-zap"></i></span>
                                                    </span>
                                                    <div class="card-subtitle fw-semibold mb-2 text-start">Top Right Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3">
                                            <div class="card custom-card mb-0">
                                                <div class="card-body p-4">
                                                    <span class="ribbon-3 top-left ribbon-info">
                                                        <span><i class="fe fe-zap"></i></span>
                                                    </span>
                                                    <div class="card-subtitle fw-semibold mb-2 text-end">Top Left Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3">
                                            <div class="card custom-card mb-0">
                                                <div class="card-body p-4">
                                                    <span class="ribbon-3 top-right ribbon-warning">
                                                        <span><i class="fe fe-zap"></i></span>
                                                    </span>
                                                    <div class="card-subtitle fw-semibold mb-2 text-start">Top Right Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-3 -->

                    <!-- Start:: row-4 -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">Ribbon Style4</div>
                                </div>
                                <div class="card-body">
                                    <div class="row gy-3">
                                        <div class="col-xl-6">
                                            <div class="card custom-card mb-0">
                                                <div class="card-body p-4">
                                                    <span class="ribbon-4 ribbon-primary top-left">
                                                        <span>May</span>
                                                    </span>
                                                    <div class="card-subtitle fw-semibold mb-2 text-end">Top Left  Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="card custom-card mb-0">
                                                <div class="card-body p-4">
                                                    <span class="ribbon-4 ribbon-secondary top-right">
                                                        <span>Jun</span>
                                                    </span>
                                                    <div class="card-subtitle fw-semibold mb-2 text-start">Top Right  Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-4 -->

                    <!-- Start:: row-5 -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        Ribbon Style5
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row gy-3">
                                        <div class="col-xl-3">
                                            <div class="card custom-card mb-0 overflow-hidden">
                                                <div class="card-body p-4">
                                                    <div class="ribbon-5 ribbon-primary top-left">OFFER</div>
                                                    <div class="card-subtitle fw-semibold mb-2 text-end">Top Left Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3">
                                            <div class="card custom-card mb-0 overflow-hidden">
                                                <div class="card-body p-4">
                                                    <div class="ribbon-5 ribbon-secondary top-right">OPEN</div>
                                                    <div class="card-subtitle fw-semibold mb-2 text-start">Top Right Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3">
                                            <div class="card custom-card mb-0 overflow-hidden">
                                                <div class="card-body p-4">
                                                    <div class="ribbon-5 ribbon-success bottom-left">CLOSE</div>
                                                    <span class="d-block mb-2">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                    <div class="card-subtitle fw-semibold text-end">Bottom Left Ribbon</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3">
                                            <div class="card custom-card mb-0 overflow-hidden">
                                                <div class="card-body p-4">
                                                    <div class="ribbon-5 ribbon-orange bottom-right">SALE</div>
                                                    <span class="d-block mb-2">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                    <div class="card-subtitle fw-semibold text-start">Bottom Right Ribbon</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-5 -->

                    <!-- Start:: row-6 -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">Ribbon Style6</div>
                                </div>
                                <div class="card-body">
                                    <div class="row gy-3">
                                        <div class="col-xl-6">
                                            <div class="card custom-card mb-0">
                                                <div class="card-body p-4">
                                                    <div class="ribbon-6 ribbon-left ribbon-primary">Service</div>
                                                    <div class="card-subtitle fw-semibold mb-2 text-end">Top Left  Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <div class="card custom-card mb-0">
                                                <div class="card-body p-4">
                                                    <div class="ribbon-6 ribbon-right ribbon-secondary">Offer</div>
                                                    <div class="card-subtitle fw-semibold mb-2 text-start">Top Right  Ribbon</div>
                                                    <span class="d-block">Join us in congratulating [Employee Name] for their outstanding contributions and dedication. Their hard work and commitment have truly set a standard for excellence. Let's celebrate their achievements together!</span> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-6 -->

<?php $content = ob_get_clean(); ?>
<!-- This code is useful for content -->

<!-- This code is useful for internal scripts  -->
<?php ob_start(); ?>
	


<?php $scripts = ob_get_clean(); ?>
<!-- This code is useful for internal scripts  -->

<!-- This code use for render base file -->
<?php include 'layouts/base.php'; ?>
<!-- This code use for render base file -->
