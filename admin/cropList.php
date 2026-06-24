<?php include("../header.php"); ?>

<?php
if (
    (isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == false) ||
    (isset($_SESSION["role"]) && $_SESSION["role"] != "1")
) {
    ?>
    <script>
        location.href="<?= $_SESSION["directory"] ?>index.php";
    </script>
<?php
}
?>

<div class="container" style=" margin-bottom: 150px; margin-top: 30px;">
    <center><h1>Crop List</h1></center>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Base Price</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Image</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="tableBody">

        </tbody>
    </table>
</div>

<?php include("../footer.php"); ?>

<script>
    setInterval(function () {
        $.get('EditcropCheck.php', function (data) {
            $("#tableBody").html(data);
        });
    }, 1000);

    function remove(id) {
        var r = confirm("Do you want to deactivate?");
        if (r == true) {

            $.get('removecrop.php', { ID: id }, function (data) {
                alert(data);
            });
        }
    }

    function active(id) {
        var r = confirm("Do you want to activate?");
        if (r == true) {

            $.get('removecrop.php', { ActiveID: id }, function (data) {
                alert(data);
            });
        }
    }
</script>
