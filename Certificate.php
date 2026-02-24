<!DOCTYPE html>
<html>
<head>
    <title>Certificate of Achievement</title>

    <style>
        body{
            font-family: "Georgia", serif;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .certificate-container{
            width: 80%;
            margin: 40px auto;
            padding: 40px;
            background: #ffffff;
            border: 10px solid #4CAF50;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            text-align: center;
        }

        h1{
            font-size: 40px;
            color: #4CAF50;
            margin-bottom: 10px;
        }

        .sub-title{
            font-size: 20px;
            margin-bottom: 30px;
            color: #555;
        }

        .student-name{
            font-size: 30px;
            font-weight: bold;
            color: #000;
            margin: 20px 0;
        }

        .details{
            font-size: 18px;
            margin: 15px 0;
        }

        .division{
            font-size: 24px;
            font-weight: bold;
            margin-top: 20px;
        }

        .footer{
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }

        .signature{
            text-align: center;
        }

        .print-btn{
            margin-top: 30px;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .print-btn:hover{
            background-color: #45a049;
        }
    </style>
</head>
<body>

<?php
if($_SERVER['REQUEST_METHOD']=='POST'){

    $name = $_POST['name'];
    $class = $_POST['class'];
    $max_marks = $_POST['max_marks'];
    $max_obtained = $_POST['marks_obtained'];

    $percentage = ($max_obtained / $max_marks) * 100;

    if($percentage >= 60){
        $division = "First Division";
        $division_color = "#4CAF50";
    }
    elseif($percentage >= 45){
        $division = "Second Division";
        $division_color = "#FFC107";
    }
    elseif($percentage >= 33){
        $division = "Third Division";
        $division_color = "#FF5722";
    }
    else{
        $division = "Failed";
        $division_color = "#FF0000";
    }
?>

<div class="certificate-container">

    <h1>Certificate of Achievement</h1>
    <div class="sub-title">This is to proudly certify that</div>

    <div class="student-name"><?php echo $name; ?></div>

    <div class="details">
        of Class <strong><?php echo $class; ?></strong>
        has successfully obtained
    </div>

    <div class="details">
        <strong><?php echo $max_obtained . " / " . $max_marks; ?></strong> Marks
    </div>

    <div class="division" style="color:<?php echo $division_color; ?>;">
        <?php echo round($percentage,2) . "% - " . $division; ?>
    </div>

    <div class="details">
        Awarded with recognition and honor for outstanding performance.
    </div>

    <div class="footer">
        <div class="signature">
            ______________________ <br>
            Teacher Signature
        </div>

        <div class="signature">
            <?php echo date("d M Y"); ?><br>
            Date
        </div>
    </div>

    <button class="print-btn" onclick="window.print()">Print Certificate</button>

</div>

<?php
}
?>

</body>
</html>