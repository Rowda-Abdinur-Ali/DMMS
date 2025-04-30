
<?php
session_start();
include 'dbconnect.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: sign-in-cover.php");
    exit();
}
$admin_id = $_SESSION['admin_id'];
$admin_query = mysqli_query($conn, "SELECT * FROM Admin WHERE id = $admin_id");
$admin = mysqli_fetch_assoc($admin_query);
?>


<!-- This code generates the base URL for the website by combining the protocol, domain name, and directory path -->
<?php
    $rootFolder = basename($_SERVER['DOCUMENT_ROOT']);
    $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . str_replace('/pages', '', dirname($_SERVER['SCRIPT_NAME']));
?>
<!-- This code generates the base URL for the website by combining the protocol, domain name, and directory path -->

<!-- This code is useful for internal styles  -->
<?php ob_start(); ?>

        <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/libs/glightbox/css/glightbox.min.css">

<?php $styles = ob_get_clean(); ?>
<!-- This code is useful for internal styles  -->

<!-- This code is useful for content -->
<?php ob_start(); ?>
	
                    <!-- Page Header -->
                    <div class="my-4 page-header-breadcrumb d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h1 class="page-title fw-medium fs-18 mb-2">Profile</h1>
                            <div class="">
                                <nav>
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item"><a href="javascript:void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Profile</li>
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
                            <div class="card custom-card profile-card overflow-hidden">
                                <div class="profile-image">
                                    <img src="<?php echo $baseUrl; ?>/assets/images/media/media-3.jpg" class="card-img-top" alt="...">
                                </div>
                                <div class="card-body p-4 pb-0 position-relative">
                                <?php
$imagePath = !empty($admin['photo']) ? $baseUrl . '/' . $admin['photo'] : $baseUrl . '/assets/images/faces/default.jpg';
?>

<span class="avatar avatar-xxl avatar-rounded bg-info online">
<img src="<?php echo $baseUrl . '/' . ($admin['photo'] ?? 'assets/images/faces/default.jpg'); ?>" alt="Profile Photo">

</span>



                                    <div class="mt-4 mb-3 d-flex align-items-center flex-wrap gap-3 justify-content-between">
                                        <div>
                                        <h5 class="fw-semibold mb-1"><?php echo htmlspecialchars($admin['name']); ?></h5>

                                        <span class="d-block fw-medium text-muted mb-1"><?php echo htmlspecialchars($admin['designation']); ?></span>

                                        <span class="text-muted"><?php echo htmlspecialchars($admin['email']); ?></span>

                                        </div>
                                        <div class="d-flex mb-0 flex-wrap gap-5"> 
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="main-card-icon primary">
                                                     
                                            
                                            
                                        </div>
                                    </div>
                                    <ul class="nav nav-tabs mb-0 tab-style-8 scaleX" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="profile-about-tab" data-bs-toggle="tab"
                                                data-bs-target="#profile-about-tab-pane" type="button" role="tab"
                                                aria-controls="profile-about-tab-pane" aria-selected="true">About</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="edit-profile-tab" data-bs-toggle="tab"
                                                data-bs-target="#edit-profile-tab-pane" type="button" role="tab"
                                                aria-controls="edit-profile-tab-pane" aria-selected="true">Edit Profile</button>
                                        </li>
                                        
                                    </ul>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End:: row-1 -->

                    <!-- Start:: row-2 -->
                    <div class="row">
    <div class="col-xl-3">
        <div class="card custom-card overflow-hidden">
            <div class="card-header">
                <div class="card-title">
                    Personal Info
                </div>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <div><span class="fw-medium me-2">Name :</span><span class="text-muted"><?php echo htmlspecialchars($admin['name'] ?? ''); ?></span></div>
                    </li>
                    <li class="list-group-item">
                        <div><span class="fw-medium me-2">Email :</span><span class="text-muted"><?php echo htmlspecialchars($admin['email'] ?? ''); ?></span></div>
                    </li>
                    <li class="list-group-item">
                        <div><span class="fw-medium me-2">Phone :</span><span class="text-muted"><?php echo htmlspecialchars($admin['phone'] ?? ''); ?></span></div>
                    </li>
                    <li class="list-group-item">
                        <div><span class="fw-medium me-2">Designation :</span><span class="text-muted"><?php echo htmlspecialchars($admin['designation'] ?? ''); ?></span></div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-xl-9">
        <div class="tab-content" id="profile-tabs">
            <div class="tab-pane show active p-0 border-0" id="profile-about-tab-pane" role="tabpanel" aria-labelledby="profile-about-tab" tabindex="0">
                <div class="card custom-card overflow-hidden">
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                        <li class="list-group-item p-4">
    <span class="fw-medium fs-15 d-block mb-3"><span class="me-1">&#10024;</span>About Me :</span>
    <p class="text-muted mb-2">
    <?php echo nl2br(htmlspecialchars($admin['about'] ?? 'No bio available.')); ?>
</p>
</li>


                        </ul>
                    </div>
                </div>
            </div>

            <div class="tab-pane p-0 border-0" id="edit-profile-tab-pane" role="tabpanel" aria-labelledby="edit-profile-tab" tabindex="0">
                <div class="card custom-card overflow-hidden">
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item p-4">
                                <span class="fw-medium fs-15 d-block mb-3">Personal Info :</span>
                                <form action="update_profile.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $admin['id']; ?>">
    <div class="row gy-4 align-items-center">
        <div class="col-xl-3"><span class="fw-medium">User Name :</span></div>
        <div class="col-xl-9"><input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($admin['name']); ?>"></div>

        <div class="col-xl-3"><span class="fw-medium">Email :</span></div>
        <div class="col-xl-9"><input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>"></div>

        <div class="col-xl-3"><span class="fw-medium">Phone :</span></div>
        <div class="col-xl-9"><input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($admin['phone']); ?>"></div>

        <div class="col-xl-3"><span class="fw-medium">Designation :</span></div>
        <div class="col-xl-9"><input type="text" class="form-control" name="designation" value="<?php echo htmlspecialchars($admin['designation']); ?>"></div>

        <div class="col-xl-3"><span class="fw-medium">About Me :</span></div>
        <div class="col-xl-9"><textarea class="form-control" name="about" rows="4"><?php echo htmlspecialchars($admin['about']); ?></textarea></div>

        <div class="col-xl-3"><span class="fw-medium">Upload Profile Photo :</span></div>
        <div class="col-xl-9">
            <input type="file" class="form-control" name="photo">
        </div>
    </div>
    <div class="text-end mt-4">
        <button type="submit" class="btn btn-primary">Update Profile</button>
    </div>
</form>
                                
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>



                    <!-- End:: row-2 -->

<?php $content = ob_get_clean(); ?>
<!-- This code is useful for content -->

<!-- This code is useful for internal scripts  -->
<?php ob_start(); ?>
	
        <!-- Gallery JS -->
        <script src="<?php echo $baseUrl; ?>/assets/libs/glightbox/js/glightbox.min.js"></script>

        <!-- Internal Profile JS -->
        <script src="<?php echo $baseUrl; ?>/assets/js/profile.js"></script>

<?php $scripts = ob_get_clean(); ?>
<!-- This code is useful for internal scripts  -->

<!-- This code use for render base file -->
<?php include 'layouts/base.php'; ?>
<!-- This code use for render base file -->
