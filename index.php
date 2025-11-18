<?php

include './backend/db.php';

// Kani siya kay Create ang, Key word to tell na create siya kay...
// INSERT INTO contacts (name, email) VALUES ('$name', '$email')
if (isset($_POST['save'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $sql = "INSERT INTO contacts (name, email) VALUES ('$name', '$email')";
    $conn->query($sql);
    header("Location: index.php");
    exit;
}



// Kani siya kay update ang, Key word to tell na update siya kay....
// UPDATE contacts SET name='$name', email='$email' WHERE id=$id
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE contacts SET name='$name', email='$email' WHERE id=$id";
    $conn->query($sql);
    header("Location: index.php");
    exit;
}



// Kani siya kay delete ang Key word to tell na delete siya kay....
// DELETE FROM contacts WHERE id=$id
if (isset($_GET['delete'])) {
    $id  = $_GET['delete'];
    $sql = "DELETE FROM contacts WHERE id=$id";
    $conn->query($sql);
    header("Location: index.php");
    exit;
}

$edit_id   = "";
$edit_name = "";
$edit_email = "";



// Kani siya kay delete ang Key word to tell na delete siya kay....
// SELECT * FROM contacts WHERE id=$edit_id
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $result  = $conn->query("SELECT * FROM contacts WHERE id=$edit_id");
    $row     = $result->fetch_assoc();
    $edit_name  = $row['name'];
    $edit_email = $row['email'];
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple CRUD</title>
    <link rel="stylesheet" href="./frontend/css/styles.css">
</head>
<body>
    
    <div class="container">
        <h1>Simple Contacts CRUD</h1>

      
        <form method="post" class="crud-form">
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">

            <label>Name:</label>
            <input type="text" name="name" required
                   value="<?php echo $edit_name; ?>">

            <label>Email:</label>
            <input type="email" name="email" required
                   value="<?php echo $edit_email; ?>">

            <?php if ($edit_id): ?>
                <button type="submit" name="update">Update</button>
                <a href="index.php" class="btn-cancel">Cancel</a>
            <?php else: ?>
                <button type="submit" name="save">Save</button>
            <?php endif; ?>
        </form>



        <!-- This is the Table structure  -->
        <h2>Contact List</h2>
        <table>
            <thead>
                <!-- tr stands for table row and th stand for table header -->
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM contacts ORDER BY id DESC");
                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                    <tr>
                        <!-- td stands for table data -->
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td>
                            <a href="index.php?edit=<?php echo $row['id']; ?>">Edit</a>
                            |
                            <a href="index.php?delete=<?php echo $row['id']; ?>"
                               onclick="return confirmDelete();">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php
                    endwhile;
                else:
                ?>
                    
                    <tr>
                        <td colspan="4" class="no-data">No contacts yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="./frontend/javascript/script.js"></script>
</body>
</html>
