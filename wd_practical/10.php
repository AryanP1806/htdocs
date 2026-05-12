<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birthday Calculator</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-wrapper { 
            background: white; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1); 
            margin-top: 50px; 
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 form-wrapper text-center">
            
            <h2 class="mb-4 text-primary">Birthday Countdown</h2>
            
            <!-- action="" means the form submits to itself -->
            <form action="" method="POST">
                <div class="mb-3 text-start">
                    <label class="form-label fw-bold">Select Birth Date:</label>
                    <input type="date" name="dob" class="form-control" required>
                </div>
                <!-- The name="submit" attribute is crucial for the PHP logic below -->
                <button type="submit" name="submit" class="btn btn-primary w-100 fw-bold mb-4">Calculate</button>
            </form>

            <?php
            // This block only runs IF the submit button was clicked
            if (isset($_POST['submit'])) {
                
                // 1. Get the date from the form
                $dob = $_POST['dob'];
                
                // 2. Extract just the month numbers
                $birthMonth = date("m", strtotime($dob));
                $currentMonth = date("m");
                
                // 3. Calculate the difference
                $monthsLeft = $birthMonth - $currentMonth;
                
                // 4. If the result is negative, it means the birthday already 
                // passed this year, so we add 12 to calculate for next year.
                if ($monthsLeft < 0) {
                    $monthsLeft = $monthsLeft + 12;
                }
                
                // 5. Display the result
                echo "<h4 class='text-success fw-bold'>Months left: $monthsLeft</h4>";
            }
            ?>

        </div>
    </div>
</div>

</body>
</html>