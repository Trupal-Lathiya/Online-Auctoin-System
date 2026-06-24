<?php
include("../header.php");

if (isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == false) {
    ?>
    <script>
        alert("Please login first...");
        location.href="<?= $_SESSION["directory"] ?>login.php";
    </script>
    <?php
}

$userid = $_SESSION["userid"];
$sql = "SELECT * FROM `user` WHERE `admin`=0 AND `ID`=$userid";
$result = $con->query($sql);
if ($result->num_rows > 0) {
    foreach ($result as $row) {
        $email = $row["email"];
        $name = $row["name"];
        $address = $row["address"];
        $phone = $row["phone"];
    }
}

$sql2 = "SELECT SUM(amount) as amount FROM `deposit` WHERE userID='$userid' AND role=1";
$result1 = $con->query($sql2);
if ($result1->num_rows > 0) {
    foreach ($result1 as $row1) {
        $amount = $row1["amount"];
    }
} else {
    $amount = '0';
}

if ($amount == "") {
    $amount = "0.00";
}
?>

<div class="container" style="margin-top: 20px; margin-bottom: 20px; width: 100%; padding: 20px;">
    <?php if (isset($_SESSION["ok"])) {
        echo ($_SESSION["ok"]);
        unset($_SESSION["ok"]);
    } ?>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="container">
            <div class="row my-2">
                <form action="profileChecker.php?id=<?= $userid ?>&&img=1" method="post" enctype="multipart/form-data">
                    <form action="profileChecker.php?id=<?= $userid ?>&&img=0" method="post">
                        <div class="col-lg-8 order-lg-2">
                            <ul class="nav nav-tabs">
                                <li class="nav-item active">
                                    <a href="" data-target="#profile" data-toggle="tab" class="nav-link active">Profile</a>
                                </li>
                                <li class="nav-item btn-secondary" style="float: right; right: 16%;    margin-top: -13px;">
                                    <a data-target="#profile" data-toggle="tab" class="nav-link active">
                                        <h4>Deposit Balance: <label style="font-family: Cambria,Times New Roman; font-stretch: expanded;"><?= $amount ?></label> INR</h4>
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content py-4">
                                <div class="tab-pane active" id="profile">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">Name</label>
                                        <div class="col-lg-9">
                                            <input name="name" class="form-control" type="text" value="<?= $name ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">Username</label>
                                        <div class="col-lg-9">
                                            <input name="text" class="form-control" type="text" value="<?= $email ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">Address</label>
                                        <div class="col-lg-9">
                                            <input name="address" class="form-control" type="text" value="<?= $address ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label">phone</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="number" value="<?= $phone ?>" name="phone">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label"></label>
                                        <div class="col-lg-9">
                                            <input type="reset" class="btn btn-secondary" value="Cancel">
                                            <input type="submit" class="btn btn-primary" value="Save Changes" name="Submit">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <form action="profileChecker.php?id=<?= $userid ?>&&img=2" method="post">
                        <div class="col-lg-8 order-lg-2">
                            <ul class="nav nav-tabs">
                                <li class="nav-item active">
                                    <a href="" data-target="#password" data-toggle="tab" class="nav-link active">Change Password</a>
                                </li>
                            </ul>
                            <div class="tab-content py-4">
                                <div class="tab-pane active" id="password">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label"> Change Password</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="password" value="" name="pass">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label"> Repeat Password</label>
                                        <div class="col-lg-9">
                                            <input class="form-control" type="password" value="" name="repeatpass">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-form-label form-control-label"></label>
                                        <div class="col-lg-9">
                                            <input type="reset" class="btn btn-secondary" value="Cancel">
                                            <input type="submit" class="btn btn-primary" value="Save Changes" name="Submit">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include("../footer.php");
?>
