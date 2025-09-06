<?php
// កំណត់ការភ្ជាប់ DB
$servername = "localhost"; // usually localhost
$username   = "root";      // MySQL username
$password   = "";          // MySQL password
$dbname     = "restaurant_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name    = $conn->real_escape_string($_POST['name']);
  $email   = $conn->real_escape_string($_POST['email']);
  $message = $conn->real_escape_string($_POST['message']);

  $sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";

  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('សាររបស់អ្នកត្រូវបានផ្ញើជោគជ័យ!');</script>";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
}
?>

<!-- HTML CONTACT FORM -->
<section class="pt-5 bg-white " id="Contact">
  <div class="container">
    <div class="row text-center mb-4">
      <h2 class="text-3xl font-bold text-gray-800">Connect With Us</h2>
      <p class="text-gray-500">ទាក់ទងមកយើងសម្រាប់ការកក់តុ ឬ សំណួរ</p>
    </div>

    <div class="row g-4">
      <!-- Contact Info -->
      <div class="col-md-6">
        <div class="p-4 bg-gray-50 rounded-2xl shadow-sm">
          <h4 class="text-xl font-semibold mb-3">ព័ត៌មានទំនាក់ទំនង</h4>
          <p class="mb-2"><strong>អាសយដ្ឋាន៖</strong> ផ្លូវលេខ 123, ភ្នំពេញ</p>
          <p class="mb-2"><strong>ទូរស័ព្ទ៖</strong> (+855) 123 456 789</p>
          <p class="mb-2"><strong>Email៖</strong> info@restaurant.com</p>
          <div class="flex gap-3 mt-3">
            <a href="#" class="text-blue-600 hover:text-blue-800">Facebook</a>
            <a href="#" class="text-pink-500 hover:text-pink-700">Instagram</a>
            <a href="#" class="text-sky-500 hover:text-sky-700">Twitter</a>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-md-6">
        <div class="p-4 bg-gray-50 rounded-2xl shadow-sm">
          <h4 class="text-xl font-semibold mb-3">ផ្ញើសារ</h4>
          <form method="POST" action="">
            <div class="mb-3">
              <label class="form-label">ឈ្មោះ</label>
              <input type="text" name="name" class="form-control rounded-xl" placeholder="បញ្ចូលឈ្មោះរបស់អ្នក" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control rounded-xl" placeholder="example@gmail.com" required>
            </div>
            <div class="mb-3">
              <label class="form-label">សារ</label>
              <textarea name="message" class="form-control rounded-xl" rows="4" placeholder="សរសេរសាររបស់អ្នក..." required></textarea>
            </div>
            <button type="submit" class="btn btn-dark w-100 rounded-xl">ផ្ញើសារ</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>