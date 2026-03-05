
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Student Notes System | Add User</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <h1>Add a User</h1>

  <form action="..//insert.php" method="post">
    <h3>Name</h3>
    <label>First name</label>
    <input type="text" name="first_name" placeholder="e.g., Juan" required>

    <label>Middle name (optional)</label>
    <input type="text" name="middle_name" placeholder="e.g., Santos">

    <label>Last name</label>
    <input type="text" name="last_name" placeholder="e.g., Dela Cruz" required>

    <label>Suffix (optional)</label>
    <input type="text" name="suffix" placeholder="e.g., Jr., III">

    <h3>Contact</h3>
    <label>Email *</label>
    <input type="email" name="email" placeholder="e.g., juan@example.com" required>

    <button type="submit" class="btn">Save</button>
  </form>

</body>
</html>
