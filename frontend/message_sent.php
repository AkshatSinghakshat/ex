<?php
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];}
    if (isset($_SESSION['role'])) {
        if ($_SESSION['role'] == 'teacher') {
            $path = "student_table.php";
        } elseif ($_SESSION['role'] == 'admin') {
            $path = "student_table.php";
        }
}
?>
<html>
<head>
    <title>Message Sent</title>
    <meta http-equiv="refresh" content="2;url=<?php echo $path; ?>"> 
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 100px;
            background-color: #f4f4f4;
        }
        .message-box {
            background: white;
            display: inline-block;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: green;
        }
        p {
            color: #555;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <h1>Message Sent Successfully!</h1>
        <p>Redirecting to Teacher Dashboard...</p>
    </div>
</body>
</html>
