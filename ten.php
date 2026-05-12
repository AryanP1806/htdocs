<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birthmonth Calculator</title>
    
</head>
<body>
    <form action="" method="POST">
        <!-- <p>Enter day</p>
        <input type="decimal" name="day" id="day"> -->
        
        <p>Enter birthdate</p>
        <!-- <input type="decimal" name="month" id="month"> -->
        
         
        <select name="day" id="day">
            <?php
                for($i = 1; $i <= 31; $i++){
                    echo "<option value='$i'>$i</option>";
                }
            ?>
        </select>

        <select name="month" id="month">
            <?php
                for($i = 1; $i <= 12; $i++){
                    echo "<option value='$i'>$i</option>";
                }
            ?>
        </select>

        <select name="year" id="year">
            <?php
                for($i = date('Y'); $i >= 1900; $i--){
                    echo "<option value='$i'>$i</option>";
                }
            ?>
        </select>
        <p></p>
        <button type="submit"> Submit</button>

    </form>
    <?php
    // $day = $_POST['day'];
    // $current_day = date('d');
    // $days = 0

    $month = $_POST['month'];
    $current_month = date('m');
    $remaining = 0;
    $passed = 0;

    if($month < $current_month){
        
        $remaining = 12 + $month - $current_month;
        echo "Your birthday passed<br>";
        echo "Its next year!<br>Time Remaining is " .$remaining;
        echo " months";
        }
        elseif($month > $current_month){   
            $remaining = $month - $current_month;
            echo "Time Remaining is " .$remaining;
            echo " months";
    }
    else{
        echo "Its your birth month";
    }
    


    ?>
</body>
</html>