<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <img class="profile-photo" src="profile-photo.webp" alt="Profile photo of Aron Owen Dsouza">
    <h1>Student Registration Form</h1>
    <p class="intro">Please fill in the details below.</p>
    <form action="process.php" method="POST">
      <label>Full Name</label><input type="text" name="name" required>
      <label>Email Address</label><input type="email" name="email" required>
      <label>Phone Number</label><input type="tel" name="phone" pattern="[0-9]{10}" maxlength="10" required>
      <label>Date of Birth</label><input type="date" name="dob" required>
      <label>Gender</label>
      <div class="radio-row">
        <label><input type="radio" name="gender" value="Male" required> Male</label>
        <label><input type="radio" name="gender" value="Female"> Female</label>
        <label><input type="radio" name="gender" value="Other"> Other</label>
      </div>
      <label>Course</label>
      <select name="course" required>
        <option value="">Select a course</option>
        <option>B.E. Computer Science</option><option>B.E. Information Science</option>
        <option>BCA</option><option>BBA</option><option>B.Com</option>
      </select>
      <label>Address</label><textarea name="address" rows="3" required></textarea>
      <button type="submit">Submit Registration</button>
      <button type="reset" class="reset">Clear Form</button>
    </form>
  </main>
</body>
</html>