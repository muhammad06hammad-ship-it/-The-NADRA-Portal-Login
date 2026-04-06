<?php
// Function to check voting age
function checkVotingAge() {
    if(isset($_POST['full_name']) && isset($_POST['birth_year'])) {
        $name = $_POST['full_name'];
        $birthYear = intval($_POST['birth_year']);
        $currentYear = 2026;
        $age = $currentYear - $birthYear;

        if($age >= 18) {
            echo "<h2 style='color: green;'>Verification Successful for $name. Age: $age</h2>";
        } else {
            echo "<h2 style='color: red;'>Access Denied: Under 18 for $name. Age: $age</h2>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NADRA e-Portal Verification</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">NADRA e-Portal Security Gate</h2>
    <!-- Form submits to the same file -->
    <form action="" method="POST">
        <div class="mb-3">
            <label for="fullName" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="fullName" name="full_name" required>
        </div>
        <div class="mb-3">
            <label for="birthYear" class="form-label">Birth Year</label>
            <input type="number" class="form-control" id="birthYear" name="birth_year" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

    <!-- Result shows here -->
    <div class="mt-4">
        <?php checkVotingAge(); ?>
    </div>
</div>
</body>
</html>