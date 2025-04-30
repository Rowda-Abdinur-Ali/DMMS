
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
                            <h1 class="page-title fw-medium fs-18 mb-2">Breakpoints</h1>
                            <div class="">
                                <nav>
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item"><a href="javascript:void(0);">Utilities</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Breakpoints</li>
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

                    <!-- Start:: row-1 -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        Containers
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover table-nowrap mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Content</th>
                                                    <th>Extra small<div class="fw-normal">&lt;576px</div>
                                                    </th>
                                                    <th>Small<div class="fw-normal">≥576px</div>
                                                    </th>
                                                    <th>Medium<div class="fw-normal">≥768px</div>
                                                    </th>
                                                    <th>Large<div class="fw-normal">≥992px</div>
                                                    </th>
                                                    <th>X-Large<div class="fw-normal">≥1200px</div>
                                                    </th>
                                                    <th>XX-Large<div class="fw-normal">≥1400px</div>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><code>.container</code></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td>540px</td>
                                                    <td>720px</td>
                                                    <td>960px</td>
                                                    <td>1140px</td>
                                                    <td>1320px</td>
                                                </tr>
                                                <tr>
                                                    <td><code>.container-sm</code></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td>540px</td>
                                                    <td>720px</td>
                                                    <td>960px</td>
                                                    <td>1140px</td>
                                                    <td>1320px</td>
                                                </tr>
                                                <tr>
                                                    <td><code>.container-md</code></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td>720px</td>
                                                    <td>960px</td>
                                                    <td>1140px</td>
                                                    <td>1320px</td>
                                                </tr>
                                                <tr>
                                                    <td><code>.container-lg</code></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td>960px</td>
                                                    <td>1140px</td>
                                                    <td>1320px</td>
                                                </tr>
                                                <tr>
                                                    <td><code>.container-xl</code></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td>1140px</td>
                                                    <td>1320px</td>
                                                </tr>
                                                <tr>
                                                    <td><code>.container-xxl</code></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td>1320px</td>
                                                </tr>
                                                <tr>
                                                    <td><code>.container-fluid</code></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                    <td><span class="text-muted">100%</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        Available breakpoints
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover table-nowrap mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Breakpoint</th>
                                                    <th>class infix</th>
                                                    <th>Dimensions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Extra small</td>
                                                    <td>None</td>
                                                    <td>576px</td>
                                                </tr>
                                                <tr>
                                                    <td>Small</td>
                                                    <td><code>sm</code></td>
                                                    <td>≥576px</td>
                                                </tr>
                                                <tr>
                                                    <td>Medium</td>
                                                    <td><code>md</code></td>
                                                    <td>≥768px</td>
                                                </tr>
                                                <tr>
                                                    <td>Large</td>
                                                    <td><code>lg</code></td>
                                                    <td>≥992px</td>
                                                </tr>
                                                <tr>
                                                    <td>Extra large</td>
                                                    <td><code>xl</code></td>
                                                    <td>≥1200px</td>
                                                </tr>
                                                <tr>
                                                    <td>Extra extra large</td>
                                                    <td><code>xxl</code></td>
                                                    <td>≥1400px</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-1 -->

<?php $content = ob_get_clean(); ?>
<!-- This code is useful for content -->

<!-- This code is useful for internal scripts  -->
<?php ob_start(); ?>
	


<?php $scripts = ob_get_clean(); ?>
<!-- This code is useful for internal scripts  -->

<!-- This code use for render base file -->
<?php include 'layouts/base.php'; ?>
<!-- This code use for render base file -->
