<!DOCTYPE html>
<html>
<head>
    <title>Certificate Generator</title>

    <style>
        body{
            font-family: Arial;
            background-color: blue;
            text-align: center;
        }

        h2{
            color: yellow;
        }

        form{
            background-color: #ffffff;
            padding: 20px;
            border: 2px solid #4CAF50;  /* fixed valid color */
            width: 40%;
            margin: 50px auto;
            box-shadow: 2px 2px 12px rgba(0,0,0,0.2);
        }

        input{
            padding: 10px;
            width: 80%;
            margin: 10px 0;
        }

        input[type="submit"]{
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover{
            background-color: #45a049;
        }

    </style>
</head>

<body>

<h2>Certificate Generator</h2>

<form method="post" action="Certificate.php">

    <label for="name">Student Name</label><br>
    <input type="text" id="name" name="name" required><br>

    <label for="class">Class:</label><br>
    <input type="text" id="class" name="class" required><br>

    <label for="max_marks">Maximum Marks:</label><br>
    <input type="number" id="max_marks" name="max_marks" required><br>

    <label for="marks_obtained">Marks Obtained:</label><br>
    <input type="number" id="marks_obtained" name="marks_obtained" required><br>

    <input type="submit" name="Submit" value="Generate Certificate">

</form>

</body>
</html>