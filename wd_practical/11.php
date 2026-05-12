<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>String Operations</title>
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
            
            <h2 class="mb-4 text-primary">String Logic</h2>
            
            <form action="" method="POST">
                <div class="mb-3 text-start">
                    <label class="form-label fw-bold">Enter a string:</label>
                    <input type="text" name="userString" class="form-control" placeholder="Type a word..." required>
                </div>
                <button type="submit" name="submit" class="btn btn-primary w-100 fw-bold mb-4">Process</button>
            </form>

            <?php
            if (isset($_POST['submit'])) {
                
                $str = $_POST['userString'];
                
                // 1. Find Length without strlen()
                $length = 0;
                // Treat the string like an array. Keep counting until you hit a slot that doesn't exist.
                while (isset($str[$length])) {
                    $length++;
                }

                // 2. Reverse without strrev()
                $reversed = '';
                // Start from the last letter (which is length - 1) and count backwards to 0
                for ($i = $length - 1; $i >= 0; $i--) {
                    $reversed .= $str[$i]; // The .= operator glues the letter to our new string
                }

                // Display Results
                echo "<div class='alert alert-success text-start'>";
                echo "<strong>Original:</strong> $str <br>";
                echo "<strong>Length:</strong> $length characters <br>";
                echo "<strong>Reversed:</strong> $reversed";
                echo "</div>";
            }
            ?>

        </div>
    </div>
</div>

</body>
</html>