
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
                            <h1 class="page-title fw-semibold fs-18 mb-2">Wallet</h1>
                            <div class="">
                                <nav>
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item"><a href="javascript:void(0);">Apps</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:void(0);">Crypto</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Wallet</li>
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
                        <div class="col-xl-8">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="card custom-card">
                                        <div class="card-header justify-content-between">
                                            <div class="card-title">
                                                BTC Wallet Address
                                            </div>
                                            <div>
                                                <button class="btn btn-primary btn-wave">Connect</button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center flex-wrap justify-content-between gap-4 mb-3">
                                                <div class="flex-fill">
                                                    <label for="btc-wallet-address1" class="form-label">Wallet Address</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" id="btc-wallet-address1" value="afb0dc8bc84625587b85415c86ef43ed8df" placeholder="Placeholder">
                                                        <button class="btn btn-primary">Copy</button>
                                                    </div>    
                                                </div> 
                                                <div>
                                                    <span class="avatar avatar-xxl border">
                                                        <img src="<?php echo $baseUrl; ?>/assets/images/media/media-68.png" class="p-1 qr-image" alt="">
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row gy-3">
                                                <div class="col-xl-4">
                                                    <div class="rounded p-3 bg-light">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="lh-1">
                                                                <span class="avatar bg-success">
                                                                    <i class="ti ti-arrow-narrow-down fs-20"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="d-block text-muted">Received</span>
                                                                <span class="d-block fw-semibold">6.2834 <span class="fs-12 text-muted fw-normal">BTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4">
                                                    <div class="rounded p-3 bg-light">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="lh-1">
                                                                <span class="avatar bg-danger">
                                                                    <i class="ti ti-caret-up fs-20"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="d-block text-muted">Sent</span>
                                                                <span class="d-block fw-semibold">2.7382 <span class="fs-12 text-muted fw-normal">BTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4">
                                                    <div class="rounded p-3 bg-light">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="lh-1">
                                                                <span class="avatar bg-secondary">
                                                                    <i class="ti ti-wallet fs-20"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="d-block text-muted">Wallet Balance</span>
                                                                <span class="d-block fw-semibold">12.5232 <span class="fs-12 text-muted fw-normal">BTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card custom-card">
                                        <div class="card-header justify-content-between">
                                            <div class="card-title">
                                                ETH Wallet Address
                                            </div>
                                            <div>
                                                <button class="btn btn-primary btn-wave">Connect</button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center flex-wrap justify-content-between gap-4 mb-3">
                                                <div class="flex-fill">
                                                    <label for="btc-wallet-address2" class="form-label">Wallet Address</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" id="btc-wallet-address2" value="afb0dc8bc84625587b85415c86ef43ed8df" placeholder="Placeholder">
                                                        <button class="btn btn-primary">Copy</button>
                                                    </div>    
                                                </div> 
                                                <div>
                                                    <span class="avatar avatar-xxl border">
                                                        <img src="<?php echo $baseUrl; ?>/assets/images/media/media-68.png" class="p-1 qr-image" alt="">
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row gy-3">
                                                <div class="col-xl-4">
                                                    <div class="rounded p-3 bg-light">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="lh-1">
                                                                <span class="avatar bg-success">
                                                                    <i class="ti ti-arrow-narrow-down fs-20"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="d-block text-muted">Received</span>
                                                                <span class="d-block fw-semibold">6.2834 <span class="fs-12 text-muted fw-normal">ETH</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4">
                                                    <div class="rounded p-3 bg-light">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="lh-1">
                                                                <span class="avatar bg-danger">
                                                                    <i class="ti ti-caret-up fs-20"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="d-block text-muted">Sent</span>
                                                                <span class="d-block fw-semibold">2.7382 <span class="fs-12 text-muted fw-normal">ETH</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4">
                                                    <div class="rounded p-3 bg-light">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="lh-1">
                                                                <span class="avatar bg-secondary">
                                                                    <i class="ti ti-wallet fs-20"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="d-block text-muted">Wallet Balance</span>
                                                                <span class="d-block fw-semibold">12.5232 <span class="fs-12 text-muted fw-normal">ETH</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card custom-card">
                                        <div class="card-header justify-content-between">
                                            <div class="card-title">
                                                LTC Wallet Address
                                            </div>
                                            <div>
                                                <button class="btn btn-primary btn-wave">Connect</button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex align-items-center flex-wrap justify-content-between gap-4 mb-3">
                                                <div class="flex-fill">
                                                    <label for="btc-wallet-address3" class="form-label">Wallet Address</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" id="btc-wallet-address3" value="afb0dc8bc84625587b85415c86ef43ed8df" placeholder="Placeholder">
                                                        <button class="btn btn-primary">Copy</button>
                                                    </div>    
                                                </div> 
                                                <div>
                                                    <span class="avatar avatar-xxl border">
                                                        <img src="<?php echo $baseUrl; ?>/assets/images/media/media-68.png" class="p-1 qr-image" alt="">
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row gy-3">
                                                <div class="col-xl-4">
                                                    <div class="rounded p-3 bg-light">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="lh-1">
                                                                <span class="avatar bg-success">
                                                                    <i class="ti ti-arrow-narrow-down fs-20"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="d-block text-muted">Received</span>
                                                                <span class="d-block fw-semibold">6.2834 <span class="fs-12 text-muted fw-normal">LTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4">
                                                    <div class="rounded p-3 bg-light">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="lh-1">
                                                                <span class="avatar bg-danger">
                                                                    <i class="ti ti-caret-up fs-20"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="d-block text-muted">Sent</span>
                                                                <span class="d-block fw-semibold">2.7382 <span class="fs-12 text-muted fw-normal">LTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4">
                                                    <div class="rounded p-3 bg-light">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="lh-1">
                                                                <span class="avatar bg-secondary">
                                                                    <i class="ti ti-wallet fs-20"></i>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="d-block text-muted">Wallet Balance</span>
                                                                <span class="d-block fw-semibold">12.5232 <span class="fs-12 text-muted fw-normal">LTC</span></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        BTC WALLET
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="lh-1">
                                                <span class="avatar avatar-rounded">
                                                    <img src="<?php echo $baseUrl; ?>/assets/images/crypto-currencies/square-color/Bitcoin.svg" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="d-block text-muted fs-12 fw-normal">Available BTC</span>
                                                <span class="fw-semibold">0.05437 BTC</span>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="fw-semibold">$1646.94 USD</span>
                                            <span class="d-block text-muted fs-12 fw-normal">In USD</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex gap-2 align-items-center justify-conent-between flex-wrap">
                                        <button class="btn btn-primary-light btn-w-lg btn-wave flex-fill">Deposit</button>
                                        <button class="btn btn-success-light btn-w-lg btn-wave flex-fill">Withdraw</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        ETH WALLET
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="lh-1">
                                                <span class="avatar avatar-rounded">
                                                    <img src="<?php echo $baseUrl; ?>/assets/images/crypto-currencies/square-color/Ethereum.svg" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="d-block text-muted fs-12 fw-normal">Available ETH</span>
                                                <span class="fw-semibold">2.3892 ETH</span>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="fw-semibold">$4581.24 USD</span>
                                            <span class="d-block text-muted fs-12 fw-normal">In USD</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex gap-2 align-items-center justify-conent-between flex-wrap">
                                        <button class="btn btn-primary-light btn-w-lg btn-wave flex-fill">Deposit</button>
                                        <button class="btn btn-success-light btn-w-lg btn-wave flex-fill">Withdraw</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        XRP WALLET
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="lh-1">
                                                <span class="avatar avatar-rounded">
                                                    <img src="<?php echo $baseUrl; ?>/assets/images/crypto-currencies/square-color/Ripple.svg" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="d-block text-muted fs-12 fw-normal">Available XRP</span>
                                                <span class="fw-semibold">234.943 XRP</span>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="fw-semibold">$192.29 USD</span>
                                            <span class="d-block text-muted fs-12 fw-normal">In USD</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex gap-2 align-items-center justify-conent-between flex-wrap">
                                        <button class="btn btn-primary-light btn-w-lg btn-wave flex-fill">Deposit</button>
                                        <button class="btn btn-success-light btn-w-lg btn-wave flex-fill">Withdraw</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        LTC WALLET
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="lh-1">
                                                <span class="avatar avatar-rounded">
                                                    <img src="<?php echo $baseUrl; ?>/assets/images/crypto-currencies/square-color/Litecoin.svg" alt="">
                                                </span>
                                            </div>
                                            <div>
                                                <span class="d-block text-muted fs-12 fw-normal">Available LTC</span>
                                                <span class="fw-semibold">37.254 LTC</span>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="fw-semibold">$3519.01 USD</span>
                                            <span class="d-block text-muted fs-12 fw-normal">In USD</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex gap-2 align-items-center justify-conent-between flex-wrap">
                                        <button class="btn btn-primary-light btn-w-lg btn-wave flex-fill">Deposit</button>
                                        <button class="btn btn-success-light btn-w-lg btn-wave flex-fill">Withdraw</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->

<?php $content = ob_get_clean(); ?>
<!-- This code is useful for content -->

<!-- This code is useful for internal scripts  -->
<?php ob_start(); ?>
	


<?php $scripts = ob_get_clean(); ?>
<!-- This code is useful for internal scripts  -->

<!-- This code use for render base file -->
<?php include 'layouts/base.php'; ?>
<!-- This code use for render base file -->
