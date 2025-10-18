<!DOCTYPE html>
<html>
    <body>
        <?php
        $time=20;
        if($time<12){
            echo "Good Morning!";
        }elseif($time>=12 and $time<=16){
            echo "Good Afternoon!";
        }
        else{
            echo "Good Evening!";
        }
        ?>
    </body>
</html>