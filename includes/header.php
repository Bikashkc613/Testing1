<?php 
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!-- HEADER SECTION START -->
<div class="navbar navbar-inverse set-radius-zero">
    <div class="container">
        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">
                <img src="assets/img/logo.png" alt="Library" style="width:40px;height:40px;border-radius:50%;" />
                <strong style="color:white;"> Library Management System </strong>
            </a>
        </div>
    </div>
</div>

<section class="menu-section">
    <div class="container">
        <div class="row ">
            <div class="col-md-12">
                <div class="navbar-collapse collapse ">
                    <ul id="menu-top" class="nav navbar-nav navbar-right">
                        <li><a href="index.php" class="menu-top-active">HOME</a></li>

                        <?php if(strlen($_SESSION['login'])>0){ ?>
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="issued-books.php">Issued Books</a></li>
                            <li><a href="my-profile.php">My Profile</a></li>
                            <li><a href="change-password.php">Change Password</a></li>
                            <li><a href="logout.php">Logout</a></li>

                            <!-- ✅ NEW LINK ADDED -->
                            <li><a href="books-available.php">Available Books / Reserve</a></li>

                        <?php } elseif(strlen($_SESSION['alogin'])>0){ ?>
                            <li><a href="admin/dashboard.php">Dashboard</a></li>
                            <li><a href="admin/manage-books.php">Manage Books</a></li>
                            <li><a href="admin/manage-issue-books.php">Issued Books</a></li>
                            <li><a href="admin/manage-authors.php">Authors</a></li>
                            <li><a href="admin/manage-categories.php">Categories</a></li>
                            <li><a href="admin/logout.php">Logout</a></li>

                        <?php } else { ?>
                            <li><a href="signup.php">Student Signup</a></li>
                            <li><a href="index.php">Student Login</a></li>
                            <li><a href="admin/index.php">Admin Login</a></li>
                        <?php } ?>

                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- HEADER SECTION END -->
