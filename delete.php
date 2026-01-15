<?php
include('index.php');

$id = $_REQUEST['id'];
$delete = mysqli_query($conn,"DELETE FROM student WHERE id='$id'");
if ($delete) {
    echo "user deleted successfully";
    header("location:createuser.php");
} else {
    echo "user deletion failed";
}
?>
