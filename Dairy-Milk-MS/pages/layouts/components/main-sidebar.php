
			<aside class="app-sidebar sticky" id="sidebar">

				<!-- Start::main-sidebar-header -->
				<div class="main-sidebar-header">
					<a href="index.php" class="header-logo">
					<img src="<?php echo $baseUrl; ?>/assets/images/brand-logos/natura2l.png" alt="logo" class="desktop-logo d-none d-lg-inline">
						<img src="<?php echo $baseUrl; ?>/assets/images/brand-logos/toggle-dark.png" alt="logo" class="toggle-dark">
						<img src="<?php echo $baseUrl; ?>/assets/images/brand-logos/desktop-dark.png" alt="logo" class="desktop-dark">
						<img src="<?php echo $baseUrl; ?>/assets/images/brand-logos/toggle-logo.png" alt="logo" class="toggle-logo">
					</a>
				</div>
				<!-- End::main-sidebar-header -->

				<!-- Start::main-sidebar -->
				<div class="main-sidebar" id="sidebar-scroll">

					<!-- Start::nav -->
					<nav class="main-menu-container nav nav-pills flex-column sub-open">
						<div class="slide-left" id="slide-left">
							<svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path> </svg>
						</div>
						<ul class="main-menu">
							<!-- Start::slide__category -->
							<li class="slide__category"><span class="category-name">Main</span></li>
							<!-- End::slide__category -->

							<!-- Start::slide -->

							<li class="slide">
								<a href="index3.php" class="side-menu__item">
									<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" color="currentColor"><path d="m9 22l-.251-3.509a3.259 3.259 0 1 1 6.501 0L15 22"/><path d="M2.352 13.214c-.354-2.298-.53-3.446-.096-4.465s1.398-1.715 3.325-3.108L7.021 4.6C9.418 2.867 10.617 2 12.001 2c1.382 0 2.58.867 4.978 2.6l1.44 1.041c1.927 1.393 2.89 2.09 3.325 3.108c.434 1.019.258 2.167-.095 4.464l-.301 1.96c-.5 3.256-.751 4.884-1.919 5.856S16.554 22 13.14 22h-2.28c-3.415 0-5.122 0-6.29-.971c-1.168-.972-1.418-2.6-1.918-5.857z"/></g></svg>
									<span class="side-menu__label">Dashboards</span>
									
								</a>
								</li>


							<li class="slide has-sub">
								<a href="javascript:void(0);" class="side-menu__item">
								<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24">  <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">   <rect width="18" height="14" x="3" y="5" rx="2"/>   <path d="M9 3v4m6-4v4M8 13h8"/>
									<span class="side-menu__label">Registration</span>
									<i class="ri-arrow-down-s-line side-menu__angle"></i>
								</a>
								<ul class="slide-menu child1">
									<li class="slide side-menu__label1">
										<a href="javascript:void(0)">Registration</a>
									</li>

									<li class="slide">
										<a href="Users.php" class="side-menu__item">Users</a>
									</li>
									<li class="slide">
										<a href="Customers.php" class="side-menu__item">Customers</a>
									</li>
									<li class="slide">
										<a href="Staff.php" class="side-menu__item">Staff</a>
									</li>
							
								</ul>
							</li>
							<!-- End::slide -->

							
							<!-- End::slide -->

							<!-- Start::slide__category -->
							<li class="slide__category"><span class="category-name">Pages</span></li>
							<!-- End::slide__category -->

							<!-- Start::slide -->
							<li class="slide has-sub">
								<a href="javascript:void(0);" class="side-menu__item">
									<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" color="currentColor"><path d="M16 17H9m7-4h-3m7.5 1c0 3.771 0 5.657-1.245 6.828S16.007 22 12 22h-.773c-3.26 0-4.892 0-6.024-.798a4.1 4.1 0 0 1-.855-.805c-.848-1.066-.848-2.6-.848-5.67v-2.545c0-2.963 0-4.445.469-5.628c.754-1.903 2.348-3.403 4.37-4.113C9.595 2 11.168 2 14.318 2c1.798 0 2.698 0 3.416.252c1.155.406 2.066 1.263 2.497 2.35c.268.676.268 1.523.268 3.216z"/><path d="M3.5 12a3.333 3.333 0 0 1 3.333-3.333c.666 0 1.451.116 2.098-.057a1.67 1.67 0 0 0 1.179-1.18c.173-.647.057-1.432.057-2.098A3.333 3.333 0 0 1 13.5 2"/></g></svg>
									<span class="side-menu__label">Pages</span>
									<i class="ri-arrow-down-s-line side-menu__angle"></i>
								</a>
								<ul class="slide-menu child1 pages-ul">
									<li class="slide side-menu__label1">
										<a href="javascript:void(0)">Pages</a>
									</li>
									
									<li class="slide has-sub">
										<a href="javascript:void(0);" class="side-menu__item">Invoice
											<i class="ri-arrow-down-s-line side-menu__angle"></i></a>
										<ul class="slide-menu child2">
											<li class="slide">
												<a href="invoice-create.php" class="side-menu__item">Create Invoice</a>
											</li>
											<li class="slide">
												<a href="invoice-details.php" class="side-menu__item">Invoice Details</a>
											</li>
											<li class="slide">
												<a href="invoice-list.php" class="side-menu__item">Invoice List</a>
											</li>
										</ul>
									</li>
									<li class="slide">
										<a href="landing.php" class="side-menu__item">Landing</a>
									</li>
									
									<li class="slide">
										<a href="profile.php" class="side-menu__item">Profile</a>
									</li>
									<li class="slide has-sub">
										<a href="javascript:void(0);" class="side-menu__item">Ecommerce
											<i class="ri-arrow-down-s-line side-menu__angle"></i></a>
										<ul class="slide-menu child2">
											<li class="slide">
												<a href="add-products.php" class="side-menu__item">Add Products</a>
											</li>
											<li class="slide">
												<a href="cart.php" class="side-menu__item">Cart</a>
											</li>
											<li class="slide">
												<a href="checkout.php" class="side-menu__item">Checkout</a>
											</li>
											<li class="slide">
												<a href="edit-products.php" class="side-menu__item">Edit Products</a>
											</li>
											<li class="slide">
												<a href="order-details.php" class="side-menu__item">Order Details</a>
											</li>
											<li class="slide">
												<a href="orders.php" class="side-menu__item">Orders</a>
											</li>
											<li class="slide">
												<a href="products.php" class="side-menu__item">Products</a>
											</li>
											<li class="slide">
												<a href="product-details.php" class="side-menu__item">Product Details</a>
											</li>
											<li class="slide">
												<a href="products-list.php" class="side-menu__item">Products List</a>
											</li>
											<li class="slide">
												<a href="wishlist.php" class="side-menu__item">Wishlist</a>
											</li>
										</ul>
									</li>
									<li class="slide">
										<a href="profile-settings.php" class="side-menu__item">Profile Settings</a>
									</li>
									
									
								</ul>
							</li>
							<!-- End::slide -->
<!-- Start::slide -->
<li class="slide has-sub">
								<a href="javascript:void(0);" class="side-menu__item">
									<svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" width="1em" height="1em" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" color="currentColor"><path d="M19.543 10.5L22 11c-.503-5.053-4.777-9-9.975-9C6.488 2 2 6.477 2 12s4.488 10 10.025 10c4.11 0 7.643-2.468 9.19-6"/><path d="M10.337 10.88c-1.08 0-1.62.78-1.74 1.26s-.12 2.22-.048 2.94c.24.9.84 1.272 1.428 1.392c.54.048 2.82.03 3.48.03c.96.018 1.68-.342 1.98-1.422c.06-.36.12-2.34-.03-2.94c-.318-.96-1.11-1.26-1.71-1.26zm-.087-.421c0-.06.008-.406.01-.84c0-.398-.034-.78.156-1.13c.71-1.414 2.75-1.27 3.254.17c.087.237.092.612.09.96c-.003.443.006.84.006.84"/></g></svg>
									<span class="side-menu__label">Authentication</span>
									<i class="ri-arrow-down-s-line side-menu__angle"></i>
								</a>
								<ul class="slide-menu child1">
									<li class="slide side-menu__label1">
										<a href="javascript:void(0)">Authentication</a>
									</li>
									
									<li class="slide has-sub">
										<a href="javascript:void(0);" class="side-menu__item">Create Password
											<i class="ri-arrow-down-s-line side-menu__angle"></i></a>
										<ul class="slide-menu child2">
											
											<li class="slide">
												<a href="create-password-cover.php" class="side-menu__item">Cover</a>
											</li>
										</ul>
									</li>      
									<li class="slide has-sub">
										<a href="javascript:void(0);" class="side-menu__item">Lock Screen
											<i class="ri-arrow-down-s-line side-menu__angle"></i></a>
										<ul class="slide-menu child2">
											
											<li class="slide">
												<a href="lockscreen-cover.php" class="side-menu__item">Cover</a>
											</li>
										</ul>
									</li>     
									<li class="slide has-sub">
										<a href="javascript:void(0);" class="side-menu__item">Reset Password
											<i class="ri-arrow-down-s-line side-menu__angle"></i></a>
										<ul class="slide-menu child2">
											
											<li class="slide">
												<a href="reset-password-cover.php" class="side-menu__item">Cover</a>
											</li>
										</ul>
									</li>     
									<li class="slide has-sub">
										<a href="javascript:void(0);" class="side-menu__item">Sign Up
											<i class="ri-arrow-down-s-line side-menu__angle"></i></a>
										<ul class="slide-menu child2">
											
											<li class="slide">
												<a href="sign-up-cover.php" class="side-menu__item">Cover</a>
											</li>
										</ul>
									</li>  
									<li class="slide has-sub">
										<a href="javascript:void(0);" class="side-menu__item">Sign In
											<i class="ri-arrow-down-s-line side-menu__angle"></i></a>
										<ul class="slide-menu child2">
							
											<li class="slide">
												<a href="sign-in-cover.php" class="side-menu__item">Cover</a>
											</li>
										</ul>
									</li> 
									<li class="slide has-sub">
										<a href="javascript:void(0);" class="side-menu__item">Two Step Verification
											<i class="ri-arrow-down-s-line side-menu__angle"></i></a>
										<ul class="slide-menu child2">
											
											<li class="slide">
												<a href="two-step-verification-cover.php" class="side-menu__item">Cover</a>
											</li>
										</ul>
									</li> 
									<li class="slide">
										<a href="under-maintenance.php" class="side-menu__item">Under Maintenance</a>
									</li>
								</ul>
							</li>
							<!-- End::slide -->
							
					</nav>

					
					<!-- End::nav -->

				</div>
				<!-- End::main-sidebar -->

			</aside>