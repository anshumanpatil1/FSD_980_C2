<?php
include 'db.php';

$message = "";
$searchData = null;

// PHP validation function
function validateInput($first_name, $last_name, $roll_no, $password, $confirm_password, $contact_no) {
    if (empty($first_name) || empty($last_name) || empty($roll_no) || empty($password) || empty($confirm_password) || empty($contact_no)) {
        return "All fields are required.";
    }

    if (!preg_match("/^[a-zA-Z ]+$/", $first_name) || !preg_match("/^[a-zA-Z ]+$/", $last_name)) {
        return "First name and Last name should contain only alphabets.";
    }

    if ($password !== $confirm_password) {
        return "Password and Confirm Password do not match.";
    }

    if (!preg_match("/^[0-9]{10}$/", $contact_no)) {
        return "Contact number must be exactly 10 digits.";
    }

    return "";
}

// INSERT
if (isset($_POST['insert'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $roll_no = trim($_POST['roll_no']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $contact_no = trim($_POST['contact_no']);

    $validationError = validateInput($first_name, $last_name, $roll_no, $password, $confirm_password, $contact_no);

    if ($validationError != "") {
        $message = $validationError;
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO students (roll_no, first_name, last_name, password, contact_no)
                VALUES ('$roll_no', '$first_name', '$last_name', '$hashed_password', '$contact_no')";

        if ($conn->query($sql) === TRUE) {
            $message = "Student record inserted successfully.";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

// SEARCH
if (isset($_POST['search'])) {
    $roll_no = trim($_POST['roll_no']);

    if (empty($roll_no)) {
        $message = "Please enter Roll No to search.";
    } else {
        $sql = "SELECT * FROM students WHERE roll_no='$roll_no'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $searchData = $result->fetch_assoc();
            $message = "Student record found.";
        } else {
            $message = "No student found with this Roll No.";
        }
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $roll_no = trim($_POST['roll_no']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $contact_no = trim($_POST['contact_no']);

    $validationError = validateInput($first_name, $last_name, $roll_no, $password, $confirm_password, $contact_no);

    if ($validationError != "") {
        $message = $validationError;
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE students 
                SET first_name='$first_name', last_name='$last_name', password='$hashed_password', contact_no='$contact_no'
                WHERE roll_no='$roll_no'";

        if ($conn->query($sql) === TRUE) {
            if ($conn->affected_rows > 0) {
                $message = "Student record updated successfully.";
            } else {
                $message = "No record found to update.";
            }
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

// DELETE
if (isset($_POST['delete'])) {
    $roll_no = trim($_POST['roll_no']);

    if (empty($roll_no)) {
        $message = "Please enter Roll No to delete.";
    } else {
        $sql = "DELETE FROM students WHERE roll_no='$roll_no'";

        if ($conn->query($sql) === TRUE) {
            if ($conn->affected_rows > 0) {
                $message = "Student record deleted successfully.";
            } else {
                $message = "No record found to delete.";
            }
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration CRUD</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateForm() {
            let firstName = document.forms["studentForm"]["first_name"].value.trim();
            let lastName = document.forms["studentForm"]["last_name"].value.trim();
            let rollNo = document.forms["studentForm"]["roll_no"].value.trim();
            let password = document.forms["studentForm"]["password"].value.trim();
            let confirmPassword = document.forms["studentForm"]["confirm_password"].value.trim();
            let contactNo = document.forms["studentForm"]["contact_no"].value.trim();

            let namePattern = /^[A-Za-z ]+$/;
            let phonePattern = /^[0-9]{10}$/;

            if (firstName === "" || lastName === "" || rollNo === "" || password === "" || confirmPassword === "" || contactNo === "") {
                alert("All fields are required.");
                return false;
            }

            if (!namePattern.test(firstName) || !namePattern.test(lastName)) {
                alert("First name and Last name should contain only alphabets.");
                return false;
            }

            if (password !== confirmPassword) {
                alert("Password and Confirm Password do not match.");
                return false;
            }

            if (!phonePattern.test(contactNo)) {
                alert("Contact number must be exactly 10 digits.");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
<div class="container">
    <h1>Student Registration System</h1>

    <?php if ($message != "") { ?>
        <div class="message"><?php echo $message; ?></div>
    <?php } ?>

    <form name="studentForm" method="post" action="" onsubmit="return validateForm();">
        <label>First Name:</label>
        <input type="text" name="first_name" value="<?php echo $searchData['first_name'] ?? ''; ?>">

        <label>Last Name:</label>
        <input type="text" name="last_name" value="<?php echo $searchData['last_name'] ?? ''; ?>">

        <label>Roll No:</label>
        <input type="text" name="roll_no" value="<?php echo $searchData['roll_no'] ?? ''; ?>">

        <label>Password:</label>
        <input type="password" name="password">

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">

        <label>Contact Number:</label>
        <input type="tel" name="contact_no" value="<?php echo $searchData['contact_no'] ?? ''; ?>">

        <button type="submit" name="insert">Insert</button>
        <button type="submit" name="search" formnovalidate>Search</button>
        <button type="submit" name="update">Update</button>
        <button type="submit" name="delete" formnovalidate onclick="return confirm('Are you sure you want to delete this record?');">Delete</button>
    </form>

    <h2>Student Records</h2>
    <table>
        <tr>
            <th>Roll No</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Contact Number</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM students");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['roll_no']}</td>
                        <td>{$row['first_name']}</td>
                        <td>{$row['last_name']}</td>
                        <td>{$row['contact_no']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No records found</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>