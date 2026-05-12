<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POST Method Example</title>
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
        <div class="col-md-5 form-wrapper">
            
            <h2 class="text-center mb-4 text-primary">POST Data Test</h2>
            
            <!-- method="POST" is the entire point of this experiment -->
            <form action="" method="POST">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Name:</label>
                    <!-- Notice the name="userName". This is what PHP reads. -->
                    <input type="text" name="userName" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Secret Code / Password:</label>
                    <input type="password" name="secretCode" class="form-control" required>
                </div>
                
                <button type="submit" name="submitBtn" class="btn btn-primary w-100 fw-bold mb-4">Send Data</button>
            </form>

            <?php
            // Check if the form was submitted using the button's name
            if (isset($_POST['submitBtn'])) {
                
                // 1. Grab the data using the exact 'name' attributes from the HTML
                $name = $_POST['userName'];
                $code = $_POST['secretCode'];
                
                // 2. Display the data
                // Note: htmlspecialchars() prevents Cross-Site Scripting (XSS) attacks. 
                // Always use it when printing user input.
                echo "<div class='alert alert-info'>";
                echo "<strong>Received Data:</strong><br>";
                echo "Name: " . htmlspecialchars($name) . "<br>";
                echo "Secret Code: " . htmlspecialchars($code);
                echo "</div>";
                
                echo "<p class='text-muted small mt-2'>Notice how the data is NOT visible in the URL bar above? That's why we use POST instead of GET.</p>";
            }
            ?>

        </div>
    </div>
</div>

</body>
</html>