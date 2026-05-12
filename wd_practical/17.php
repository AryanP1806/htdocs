<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temperature Converter</title>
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
            
            <h2 class="mb-4 text-primary">Temp Converter</h2>
            
            <form action="" method="POST">
                <div class="mb-3 text-start">
                    <label class="form-label fw-bold">Temperature in Celsius (°C):</label>
                    <input type="number" step="any" name="celsiusInput" class="form-control" placeholder="e.g. 25" required>
                </div>
                <button type="submit" name="submitBtn" class="btn btn-primary w-100 fw-bold mb-4">Convert to Fahrenheit</button>
            </form>

            <?php
            // 1. Declare the custom function BEFORE you use it
            function convertToFahrenheit($c) {
                $f = ($c * 9/5) + 32;
                return $f;
            }

            // 2. Check if the form was submitted
            if (isset($_POST['submitBtn'])) {
                
                // 3. Grab the input data
                $celsius = $_POST['celsiusInput'];
                
                // 4. Call the function and store the result
                $fahrenheit = convertToFahrenheit($celsius);
                
                // 5. Display the output
                echo "<h4 class='text-success fw-bold border p-2'>$celsius °C = $fahrenheit °F</h4>";
            }
            ?>

        </div>
    </div>
</div>

</body>
</html>