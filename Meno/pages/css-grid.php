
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
                            <h1 class="page-title fw-medium fs-18 mb-2">Css Grid</h1>
                            <div class="">
                                <nav>
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item"><a href="javascript:void(0);">Utilities</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Css Grid</li>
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
                        <div class="col-xxl-6">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                starts
                                            </div>
                                        </div>
                                        <div class="card-body bd-example-cssgrid text-center">
                                            <div class="grid">
                                                <div class="g-col-3 g-start-2">.g-col-3 .g-start-2</div>
                                                <div class="g-col-4 g-start-6">.g-col-4 .g-start-6</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                Responsive
                                            </div>
                                        </div>
                                        <div class="card-body bd-example-cssgrid text-center">
                                            <div class="grid mb-3">
                                                <div class="g-col-md-4">.g-col-md-4</div>
                                                <div class="g-col-md-4">.g-col-md-4</div>
                                                <div class="g-col-md-4">.g-col-md-4</div>
                                            </div>
                                            <p>Compare that to this two column layout at all viewports.</p>
                                            <div class="grid">
                                                <div class="g-col-6">.g-col-6</div>
                                                <div class="g-col-6">.g-col-6</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                Auto columns
                                            </div>
                                        </div>
                                        <div class="card-body bd-example-cssgrid">
                                            <p>When there are no classes on the grid items (the immediate children of a
                                                <span class="text-danger">.grid</span>),
                                                each grid item will automatically be sized to one column.
                                            </p>
                                            <div class="grid mb-3 text-center">
                                                <div class="g-col-6">.g-col-6</div>
                                                <div class="g-col-6">.g-col-6</div>
        
                                                <div class="g-col-6">.g-col-6</div>
                                                <div class="g-col-6">.g-col-6</div>
                                            </div>
                                            <p>This behavior can be mixed with grid column classes.</p>
                                            <div class="grid text-center grid-col-mixed-responsive">
                                                <div class="g-col-6">.g-col-6</div>
                                                <div>1</div>
                                                <div>1</div>
                                                <div>1</div>
                                                <div>1</div>
                                                <div>1</div>
                                                <div>1</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                Columns and gaps
                                            </div>
                                        </div>
                                        <div class="card-body bd-example-cssgrid text-center">
                                            <div class="grid mb-3" style="--bs-columns: 4; --bs-gap: 5rem;">
                                                <div class="g-col-2">.g-col-2</div>
                                                <div class="g-col-2">.g-col-2</div>
                                            </div>
                                            <div class="grid" style="--bs-columns: 10; --bs-gap: 1rem;">
                                                <div class="g-col-6">.g-col-6</div>
                                                <div class="g-col-4">.g-col-4</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                Gaps
                                            </div>
                                        </div>
                                        <div class="card-body bd-example-cssgrid text-center">
                                            <P>Change the vertical gaps only by modifying the <span
                                                    class="text-danger">row-gap</span>. Note that we use gap on
                                                <span class="text-danger">.grid</span>s, but row-gap and <Span
                                                    class="text-danger">column-gap</Span>can be modified as needed.
                                            </P>
                                            <div class="grid mb-3" style="row-gap: 0;">
                                                <div class="g-col-6 mb-1">.g-col-6</div>
                                                <div class="g-col-6 mb-1">.g-col-6</div>
        
                                                <div class="g-col-6 mb-1">.g-col-6</div>
                                                <div class="g-col-6 mb-1">.g-col-6</div>
                                            </div>
                                            <p>Because of that, you can have different vertical and horizontal gaps, which
                                                can
                                                take a single value (all sides) or a pair of values (vertical and
                                                horizontal).
                                                This can be applied with an inline style for <span
                                                    class="text-danger">gap</span>, or with our <span
                                                    class="text-danger">--bs-gap</span> CSS
                                                variable.</p>
                                            <div class="grid" style="--bs-gap: .25rem 1rem;">
                                                <div class="g-col-6">.g-col-6</div>
                                                <div class="g-col-6">.g-col-6</div>
        
                                                <div class="g-col-6">.g-col-6</div>
                                                <div class="g-col-6">.g-col-6</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-6">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                Three columns
                                            </div>
                                        </div>
                                        <div class="card-body bd-example-cssgrid text-center">
                                            <div class="grid">
                                                <div class="g-col-4">.g-col-4</div>
                                                <div class="g-col-4">.g-col-4</div>
                                                <div class="g-col-4">.g-col-4</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                Wrapping
                                            </div>
                                        </div>
                                        <div class="card-body bd-example-cssgrid text-center">
                                            <div class="grid">
                                                <div class="g-col-6">.g-col-6</div>
                                                <div class="g-col-6">.g-col-6</div>
        
                                                <div class="g-col-6">.g-col-6</div>
                                                <div class="g-col-6">.g-col-6</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                Nesting
                                            </div>
                                        </div>
                                        <div class="card-body bd-example-cssgrid text-center nesting-grid-reponsive">
                                            <div class="grid" style="--bs-columns: 3;">
                                                <div>
                                                    First auto-column
                                                    <div class="grid">
                                                        <div>Auto-column</div>
                                                        <div>Auto-column</div>
                                                    </div>
                                                </div>
                                                <div>
                                                    Second auto-column
                                                    <div class="grid" style="--bs-columns: 12;">
                                                        <div class="g-col-6">6 of 12</div>
                                                        <div class="g-col-4">4 of 12</div>
                                                        <div class="g-col-2">2 of 12</div>
                                                    </div>
                                                </div>
                                                <div>Third auto-column</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                No grid classes
                                            </div>
                                        </div>
                                        <div class="card-body bd-example-cssgrid text-center">
                                            <div class="grid" style="--bs-columns: 3;">
                                                <div>Auto-column</div>
                                                <div>Auto-column</div>
                                                <div>Auto-column</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                Adding rows
                                            </div>
                                        </div>
                                        <div class="card-body bd-example-cssgrid text-center">
                                            <div class="grid" style="--bs-rows: 3; --bs-columns: 3;">
                                                <div>Auto-column</div>
                                                <div class="g-start-2" style="grid-row: 2">Auto-column</div>
                                                <div class="g-start-3" style="grid-row: 3">Auto-column</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header">
                                            <div class="card-title">
                                                Customizing
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Variable</th>
                                                            <th>Fallback value</th>
                                                            <th>Description</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td><code>--bs-rows</code></td>
                                                            <td><code>1</code></td>
                                                            <td>The number of rows in your grid template</td>
                                                        </tr>
                                                        <tr>
                                                            <td><code>--bs-columns</code></td>
                                                            <td><code>12</code></td>
                                                            <td>The number of columns in your grid template</td>
                                                        </tr>
                                                        <tr>
                                                            <td><code>--bs-gap</code></td>
                                                            <td><code>1.5rem</code></td>
                                                            <td>The size of the gap between columns (vertical and
                                                                horizontal)
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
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
