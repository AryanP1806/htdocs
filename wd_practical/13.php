<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Arrays</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .list-wrapper { 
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
        <div class="col-md-5 list-wrapper text-center">
            
            <h2 class="mb-4 text-primary">Semester Subjects</h2>

            <?php
            // 1. Store values in an array. 
            // In modern PHP, you can use [] instead of writing array()
            $subjects = [
                "Discrete Mathematics", 
                "Computer Organization & Architecture", 
                "Database Management Systems", 
                "Internet of Things", 
                "Environmental Studies"
            ];

            // 2. Display the values using a foreach loop and Bootstrap list classes
            echo "<ul class='list-group text-start'>";
            
            // The foreach loop automatically goes through every item in the array one by one
            foreach ($subjects as $item) {
                // We wrap each item in an HTML <li> tag to make it a list
                echo "<li class='list-group-item fs-5'>$item</li>";
            }
            
            echo "</ul>";
            ?>

        </div>
    </div>
</div>

</body>
</html>