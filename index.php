<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simpex | Student Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- SECTION 1: HEADER -->
<header class="hero">
    <div class="hero-content">
        <h1>Simpex</h1>
        <p>Smart Student Management Solutions for Modern Institutions</p>
        <a href="#student-form" class="btn">Manage Students</a>
    </div>
</header>

<!-- SECTION 2: SERVICES -->
<section class="services" id="services">
    <h2>Our Services</h2>
    <div class="service-cards">
        <div class="card">
            <h3>Student Records</h3>
            <p>Manage student details including name, roll number, and class.</p>
        </div>
        <div class="card">
            <h3>Marks Management</h3>
            <p>Store and analyze subject-wise marks accurately.</p>
        </div>
        <div class="card">
            <h3>Secure Database</h3>
            <p>Reliable and secure academic record storage.</p>
        </div>
    </div>
</section>

<!-- SECTION 3: STUDENT FORM -->
<section class="student-form" id="student-form">
    <h2>Add Student Record</h2>

    <form action="add_student.php" method="POST">
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="text" name="roll" placeholder="Roll Number" required>
        <input type="text" name="studentClass" placeholder="Class" required>
        <button type="submit">Add Student</button>
    </form>

    <h3>Student List</h3>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Roll No</th>
                <th>Class</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include "view_students.php";

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['name']}</td>
                            <td>{$row['roll_no']}</td>
                            <td>{$row['class']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='3'>No students found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</section>

<!-- SECTION 4: FOOTER -->
<footer class="footer">
    <p><strong>Simpex</strong> – Student Management Company</p>
    <p>Email: info@simpex.com | Phone: +91 90000 00000</p>
    <p>© 2026 Simpex. All Rights Reserved.</p>
</footer>

</body>
</html>
