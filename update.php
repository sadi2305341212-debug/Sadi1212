<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission (update)
    $id = $_POST['id'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE user SET name=?, address=?, phone_number=?, email=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $address, $phone, $email, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error updating student: " . $conn->error;
    }

} elseif (isset($_GET['id'])) {
    // Show form
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM user WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
    } else {
        die("No student found with ID: $id");
    }
} else {
    die("ID is not specified.");
}
?>

<h2>Edit Student</h2>
<form action="update.php" method="POST">
  <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

  <label for="name">Name:</label>
  <input type="text" name="name" value="<?php echo htmlspecialchars($data['name']); ?>"><br><br>

  <label for="address">Address:</label>
  <input type="text" name="address" value="<?php echo htmlspecialchars($data['address']); ?>"><br><br>

  <label for="phone">Phone:</label>
  <input type="text" name="phone" value="<?php echo htmlspecialchars($data['phone_number']); ?>"><br><br>

  <label for="email">Email:</label>
  <input type="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>"><br><br>

  <input type="submit" value="Update">
</form>
