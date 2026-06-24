<!DOCTYPE html>
<html lang="en">

<?php
include("dbCon.php");
$con = connection();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$_SESSION["directory"] = "http://localhost/project/";
if (!isset($_SESSION["isLogedIn"])) {
    $_SESSION["isLogedIn"] = false;
}
?>

<head>
    <title>Crop Auction</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= $_SESSION["directory"] ?>css/bootstrap.min.css" media="all" />
    <!-- Custom Styles -->
    <link rel="stylesheet" href="<?= $_SESSION["directory"] ?>css/style.css">
    
    <link rel="stylesheet" type="text/css" href="<?=$_SESSION["directory"]?>css/slick.css">
    <link rel="stylesheet" type="text/css" href="<?=$_SESSION["directory"]?>css/slick-theme.css">
    <!-- Font Awesome (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Google Fonts -->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700' rel='stylesheet' type='text/css'>
    <link href="http://fonts.googleapis.com/css?family=Raleway:500,800" rel="stylesheet" property="stylesheet" type="text/css" media="all" />
    <!-- Bootstrap (CDN) -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <!-- jQuery (CDN) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
    <!-- Bootstrap JS (CDN) -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
    <!-- jQuery UI (CDN) -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
</head>

<body>
    <!-- Header -->
    <div class="header header-static">
        <!-- Topbar -->
        <div class="topbar">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="col-xs-3 custom-col-left form-group">
                            <div class="spa-search">
                                <form action="<?= $_SESSION["directory"] ?>customer/cropsearch.php" method="post">
                                    <input type="text" placeholder="Search Crop ..." value="" class="form-control input-group-lg" style="width: 100%" name="Search">
                                </form>
                            </div>
                        </div>
                        <ul class="list-inline topbar-right pull-right">
                            <li>
                                <?php if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true) && (isset($_SESSION["role"]) && $_SESSION["role"] == "0")) { ?>
                                    <a href="<?= $_SESSION["directory"] ?>customer/profile.php">Account</a>
                                <?php } ?>
                            </li>
                            <li>
                                <?php if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true)) { ?>
                                    <a href="<?= $_SESSION["directory"] ?>logout.php" onclick="return confirm_alert(this);">Logout (<?php if (isset($_SESSION["username"])) {
                                                                                                                                            echo ($_SESSION["username"]);
                                                                                                                                        } ?>)</a>
                                <?php } else { ?>
                                    <a href="<?= $_SESSION["directory"] ?>login.php">Login / Register</a>
                            </li>
                        <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Topbar -->
        <!-- Navbar -->
        <div class="navbar navbar-default mega-menu" role="navigation" style="background-color: white;">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".cd-navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse cd-navbar-collapse">
                    <!-- Nav Menu -->
                    <ul class="nav navbar-nav">
                        <li class="dropdown">
                            <?php if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true) && (isset($_SESSION["role"]) && $_SESSION["role"] == "1")) { ?>
                                <a href="<?= $_SESSION["directory"] ?>admin/cropList.php">Crop List</a>
                            <?php } else { ?>
                                <a href="<?= $_SESSION["directory"] ?>index.php">Home</a>
                        </li>
                    <?php } ?>
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-hover="dropdown" data-toggle="dropdown">
                            Crop
                        </a>
                        <ul class="dropdown-menu">
                            <?php if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true) && (isset($_SESSION["role"]) && $_SESSION["role"] == "1")) { ?>
                                <li><a href="<?= $_SESSION["directory"] ?>admin/veggie.php">Vegetable</a></li>
                                <li><a href="<?= $_SESSION["directory"] ?>admin/fruit.php">Fruit</a></li>
                            <?php } else { ?>
                                <li><a href="<?= $_SESSION["directory"] ?>customer/veggie.php">Vegetable</a></li>
                                <li><a href="<?= $_SESSION["directory"] ?>customer/fruit.php">Fruit</a></li>
                            <?php } ?>
                        </ul>
                    </li>
                    <li class="btn-product">
                        <a href="<?= $_SESSION["directory"] ?>customer/topBidder.php">Top Bidder</a>
                    </li>
                    <?php if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true) && (isset($_SESSION["role"]) && $_SESSION["role"] != "1")) { ?>
                        <li class="btn-product">
                            <a href="<?= $_SESSION["directory"] ?>customer/myBid.php">My Bidding List</a>
                        </li>
                        <li class="btn-product">
                            <a href="<?= $_SESSION["directory"] ?>customer/makePayment.php">Make Payment</a>
                        </li>
                        <!-- <li>      
                            <a href="<?= $_SESSION["directory"] ?>customer/faq.php">FAQ</a>
                        </li> -->
                    <?php } ?>
                    <?php if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true) && (isset($_SESSION["role"]) && $_SESSION["role"] == "1")) { ?>
                        <li class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle" data-hover="dropdown" data-toggle="dropdown" data-delay="1000">
                                More
                            </a>
                            <ul class="dropdown-menu">
                                <!-- <li><a href="<?= $_SESSION["directory"] ?>admin/cropDelivery.php">Crop Delivery List</a></li> -->
                                <li><a href="<?= $_SESSION["directory"] ?>admin/userlist.php">User List</a></li>
                                <li><a href="<?= $_SESSION["directory"] ?>admin/farmerlist.php">Farmer List</a></li>
                                <li><a href="<?= $_SESSION["directory"] ?>admin/deposit.php">Deposit Checking</a></li>
                            </ul>
                        </li>
                    <?php } ?>
                    </ul>
                    <!-- End Nav Menu -->
                </div>
            </div>
        </div>
        <!-- End Navbar -->
    </div>
    <!-- End Header -->
    <script type="text/javascript">
        function confirm_alert(node) {
            return confirm("Are you sure want to Logout?");
        }
    </script>
</body>

</html>
