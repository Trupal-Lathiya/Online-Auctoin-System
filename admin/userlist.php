<?php 
include("../header.php");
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

<div class="container mainbody">
<center>
    <h1>Buyer List</h1>
</center>        
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Username</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="tableBody">
      
        </tbody>
    </table>
</div>

<?php include("../footer.php"); ?>

<script>
    setInterval(function() {
        $.get('userCheck.php', function(data) {
            $("#tableBody").html(data);
        });
    }, 1000);

    function block(id) {
        var r = confirm("Do you want to unblock?");
        if (r == true) {
            $.get('userStatus.php', { ID: id }, function(data) {
                alert(data);
            });
        }
    }

    function unblock(id) {
        var r = confirm("Do you want to block?");
        if (r == true) {
            $.get('userStatus.php', { ActiveID: id }, function(data) {
                alert(data);
            });
        }
    }
</script>
