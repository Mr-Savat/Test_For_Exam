<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 20px;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        form {
            background-color: #ffffff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
            margin-bottom: 20px;
        }

        /* Style for text and number inputs and labels */
        form br {
            display: none; /* Hide the <br> tags */
        }

        form > * {
            display: block;
            margin-bottom: 15px;
        }
        
        input[type="text"],
        input[type="number"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Include padding and border in the element's total width and height */
            margin-top: 5px; /* Space between label and input */
        }
        
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        
        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        p {
            color: #555;
            font-size: 14px;
        }
        
    </style>
</head>
<body>
    <form action="form1.php" method="post">
        Name: <input type="text" name="username"><br>
        Age: <input type="number" name="age"><br>
        Password: <input type="password" name="password"><br>
        <input type="submit" value="Submit">
    </form>
    
    <p>This is a sample form page.</p>
    
    <?php
    // These lines are PHP and will only display the output AFTER the form is submitted
    // and if the form is processed by a PHP server configured to run 'form1.php'.
    // They are left as is, but be aware they won't show anything until submission.
    echo $_POST['username'];
    echo $_POST['age'];
    echo $_POST['password'];
    ?>
    
</body>
</html>