<?php
// Customers.php
session_start();
include 'dbconnect.php';

// fetch active landmarks
$landmarks = mysqli_query($conn, "SELECT id, Name FROM Landmark WHERE Status = 1");
  
// build base URL
$rootFolder = basename($_SERVER['DOCUMENT_ROOT']);
$baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://')
         . $_SERVER['HTTP_HOST']
         . str_replace('/pages', '', dirname($_SERVER['SCRIPT_NAME']));
?>

<?php ob_start(); ?>
  <!-- Prism CSS -->
  <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/libs/prismjs/themes/prism-coy.min.css">
<?php $styles = ob_get_clean(); ?>

<?php ob_start(); ?>
  <div class="my-4 page-header-breadcrumb d-flex align-items-center justify-content-between flex-wrap gap-2">
    <div>
      <h1 class="page-title fw-medium fs-18 mb-2">Customer</h1>
      <nav>
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="javascript:void(0);">Registration</a></li>
          <li class="breadcrumb-item active" aria-current="page">Customer</li>
        </ol>
      </nav>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <button class="btn btn-secondary btn-icon btn-wave" data-bs-toggle="tooltip" title="Download">
        <i class="ti ti-download"></i>
      </button>
      <button class="btn btn-success btn-icon btn-wave" data-bs-toggle="tooltip" title="Share">
        <i class="ti ti-share-3"></i>
      </button>
    </div>
  </div>

  <form action="customer_process.php" method="POST">
    <div class="row">

      <!-- First Name -->
      <div class="col-md-6 mb-3">
        <label class="form-label">First Name</label>
        <input type="text" class="form-control" name="fname" placeholder="First name" required>
      </div>

      <!-- Last Name -->
      <div class="col-md-6 mb-3">
        <label class="form-label">Last Name</label>
        <input type="text" class="form-control" name="lname" placeholder="Last name" required>
      </div>

      <!-- Address -->
      <div class="col-md-6 mb-3">
        <label class="form-label">Address</label>
        <input type="text" class="form-control" name="address" placeholder="Street" required>
      </div>

      <!-- Landmark -->
      <div class="col-md-6 mb-3">
        <label class="form-label">Landmark</label>
        <select name="landmarkid" class="form-select" required>
          <option value="">Select Landmark</option>
          <?php while($lm = mysqli_fetch_assoc($landmarks)): ?>
            <option value="<?php echo $lm['id'] ?>">
              <?php echo htmlspecialchars($lm['Name']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <!-- Gender -->
      <div class="col-md-6 mb-3">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select" required>
          <option value="">Select gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
        </select>
      </div>

      <!-- Email -->
      <div class="col-md-6 mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="emailid" placeholder="Email" required>
      </div>

      <!-- Password -->
      <div class="col-md-6 mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" placeholder="Password" required>
      </div>

      <!-- Contact Number -->
      <div class="col-md-6 mb-3">
        <label class="form-label">Contact Number</label>
        <input type="text" class="form-control" name="contactno" placeholder="Phone number" required>
      </div>

      <!-- (DOB removed since it isn't in your table) -->

      <div class="col-md-12">
        <button type="submit" class="btn btn-primary">Sign Up</button>
      </div>
    </div>
  </form>
<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
  <!-- Prism JS -->
  <script src="<?php echo $baseUrl; ?>/assets/libs/prismjs/prism.js"></script>
  <script src="<?php echo $baseUrl; ?>/assets/js/prism-custom.js"></script>
<?php $scripts = ob_get_clean(); ?>

<?php include 'layouts/base.php'; ?>
