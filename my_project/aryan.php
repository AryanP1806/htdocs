<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 border p-4 shadow-sm bg-white rounded">
            <h1 class="text-center mb-4">Login Form</h1>
            
            <form action="" method="post" id="myLoginForm">
                <div class="mb-3">
                    <label class="form-label">Name:</label>
                    <input type="text" name="fullName" id="fullName" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Roll no:</label>
                    <input type="text" name="rollNo" id="rollNo" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email ID:</label>
                    <input type="text" name="email" id="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Contact:</label>
                    <input type="text" name="contact" id="contact" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password:</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>

                <div class="d-grid">
                    <input type="submit" value="LOGIN" name="login" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById("myLoginForm").addEventListener("submit", function (event) {
    // Note: In a real app, you'd use event.preventDefault() here to stop the page from refreshing
    
    var fullName = document.getElementById("fullName").value;
    var rollNo = document.getElementById("rollNo").value;
    var email = document.getElementById("email").value;
    var contact = document.getElementById("contact").value;
    var password = document.getElementById("password").value;

    // Pattern matching logic from your images
    var patternName = /^[a-zA-Z\s]*$/;

    if(fullName){
        for(var index=0; index < fullName.length; index++){
            var found = fullName[index].match(patternName);
            document.write(found); 
        }
    } else {
        document.write("Enter Full Name");
    }
});
</script>

</body>
</html>