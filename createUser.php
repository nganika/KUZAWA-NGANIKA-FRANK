<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body>

<form method="POST" action="">
    First Name: <input type="text" name="firstname"><br><br>
    Last Name: <input type="text" name="lastname"><br><br>
    Age: <input type="number" name="age"><br><br>

    <input type="submit" name="submit" value="ok">
</form>

</body>
</html>

<?php
include("index.php");

if (isset($_POST['submit'])) {

    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $age       = $_POST['age'];

    $query = mysqli_query(
        $conn,
        "INSERT INTO student (firstname, lastname, age) 
         VALUES ('$firstname', '$lastname', '$age')"
    );

    if ($query) {
        echo "user created successfully";
    } else {
        echo "user creation failed";
    }
}
?>

<table border="1" cellspacing="0" cellpadding="10" align="center" width="100%">
<tr>
    <td>firstname</td>
    <td>lastname</td>
    <td>age</td>
    <td>edit</td>
    <td>delete</td>
</tr>

<?php
$select = mysqli_query($conn, "SELECT * FROM student");
while ($row = mysqli_fetch_array($select)) {
?>
<tr>
    <td><?php echo $row['firstname']; ?></td>
    <td><?php echo $row['lastname']; ?></td>
    <td><?php echo $row['age']; ?></td>
    <td><a href="edit.php?id=<?php echo $row['id']; ?>">edit</a></td>
    <td><a href="delete.php? id=<?php echo $row['id']; ?>">delete</a></td>
</tr>
<?php
}
?>
</table>
