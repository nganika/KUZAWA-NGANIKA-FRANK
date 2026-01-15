<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

<?php
include('index.php');
$id = $_REQUEST['id'];
?>
</head>

<body>
<?php
$query = mysqli_query($conn, "SELECT * FROM student WHERE id='$id'");
$row = mysqli_fetch_array($query);
?>

<form method="POST">
    First Name:
    <input type="text" name="firstname" value="<?php echo $row['firstname']; ?>"><br><br>

    Last Name:
    <input type="text" name="lastname" value="<?php echo $row['lastname']; ?>"><br><br>

    Age:
    <input type="number" name="age" value="<?php echo $row['age']; ?>"><br><br>

    <input type="submit" name="submit" value="ok">
</form>

<?php
if (isset($_POST['submit'])) {

    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $age       = $_POST['age'];

    $update = mysqli_query(
        $conn,
        "UPDATE student SET firstname='$firstname', lastname='$lastname', age='$age' WHERE id='$id'"
    );

    if ($update) {
        echo "<script>alert('User updated successfully');</script>";
        echo "<script>window.location.href='createuser.php';</script>";
    } else {
        echo "User update failed";
    }
}
?>
</body>
</html>
