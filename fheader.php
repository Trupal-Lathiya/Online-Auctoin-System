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
    <link rel="stylesheet" href="<?= $_SESSION["directory"] ?>css/bootstrap.min.css" media="all" />
    <link rel="stylesheet" href="<?= $_SESSION["directory"] ?>css/style.css">
    <link rel="stylesheet" type="text/css" href="<?=$_SESSION["directory"]?>css/slick.css">
    <link rel="stylesheet" type="text/css" href="<?=$_SESSION["directory"]?>css/slick-theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href='http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700' rel='stylesheet' type='text/css'>
    <link href="http://fonts.googleapis.com/css?family=Raleway:500,800" rel="stylesheet" property="stylesheet" type="text/css" media="all" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
</head>



<body>
    <div class="header header-static">
        <div class="topbar">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="col-xs-3 custom-col-left form-group">
                            <div class="spa-search">
                                <form action="<?= $_SESSION["directory"] ?>farmer/cropsearch.php" method="post">
                                    <input type="text" placeholder="search your keyword ..." value="" class="form-control input-group-lg" style="width: 150%" name="Search">
                                </form>
                            </div>
                        </div>
                        <ul class="list-inline topbar-right pull-right">
                            <li>
                                <?php if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true) && (isset($_SESSION["role"]) && $_SESSION["role"] == "0")) { ?>
                                    <a href="<?= $_SESSION["directory"] ?>farmer/fprofile.php">Account</a>
                                <?php } ?>
                            </li>
                            <li>
                                <?php
                                if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true)) { ?>
                                    <a href="<?= $_SESSION["directory"] ?>logout.php" onclick="return confirm_alert(this);">Logout (<?php if (isset($_SESSION["username"])) {
                                                                                                                                            echo ($_SESSION["username"]);
                                                                                                                                        } ?>)</a>
                                <?php    } else { ?>
                                    <a href="<?= $_SESSION["directory"] ?>login.php">Login</a> | <a href="<?= $_SESSION["directory"] ?>login.php">Register</a>
                            </li>
                        <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="navbar navbar-default mega-menu" role="navigation" style="background-color: white;">
            <div class="container">
                <div class="collapse navbar-collapse cd-navbar-collapse">
                    <ul class="nav navbar-nav">
                        <li class="dropdown">
                            <?php if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true) && (isset($_SESSION["role"]) && $_SESSION["role"] == "1")) { ?>
                                <a href="<?= $_SESSION["directory"] ?>admin/report.php">Dashboard</a>
                            <?php  } else { ?>
                                <a href="<?= $_SESSION["directory"] ?>home.php">Home</a>
                            <?php   }  ?>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle" data-hover="dropdown" data-toggle="dropdown">Crop</a>
                            <ul class="dropdown-menu">
                                <?php
                                if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true) && (isset($_SESSION["role"]) && $_SESSION["role"] == "1")) { ?>
                                    <li><a href="<?= $_SESSION["directory"] ?>admin/Editcar.php">Vegetable</a></li>
                                    <li><a href="<?= $_SESSION["directory"] ?>admin/EditBike.php">Fruit</a></li>
                                <?php } else {  ?>
                                    <li><a href="<?= $_SESSION["directory"] ?>farmer/editveggie.php">Vegetable</a></li>
                                    <li><a href="<?= $_SESSION["directory"] ?>farmer/editfruit.php">Fruit</a></li>
                                <?php } ?>
                            </ul>
                        </li>
                        <?php
                        if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == true) && (isset($_SESSION["role"]) && $_SESSION["role"] != "1")) { ?>
                            <li class="btn-product"><a href="<?= $_SESSION["directory"] ?>farmer/croplist.php">Crop List</a></li>
                            <li class="btn-product"><a href="<?= $_SESSION["directory"] ?>farmer/Addcrop.php">Add Crop</a></li>
                            <li class="btn-product"><a href="<?= $_SESSION["directory"] ?>farmer/ftopBidder.php">Bidder List</a></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        function confirm_alert(node) {
            return confirm("Are you sure want to Logout?");
        }
    </script>
</body>

</html>
