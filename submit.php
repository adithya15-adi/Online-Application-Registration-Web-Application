<?php
function clean($v)
{
    return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $course = clean($_POST['course'] ?? '');
} else {
    header('Location: index.html');
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Application Submitted</title>
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link href="style.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 40px;
            color: #fff;
        }

        .result {
            max-width: 650px;
            margin: 30px auto;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
            color: #fff;
        }

        .result h2 {
            margin-top: 0;
            text-align: center;
            font-size: 28px;
        }

        .result p {
            text-align: center;
            font-size: 15px;
            opacity: 0.9;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 18px 0;
        }

        .label {
            width: 40%;
            font-weight: 600;
            opacity: 0.9;
        }

        .value {
            width: 60%;
            font-weight: 500;
        }

        .btn-row {
            text-align: center;
            margin-top: 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .back-btn,
        .print-btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 15px;
            cursor: pointer;
            margin: 10px;
            transition: 0.3s;
        }

        .back-btn {
            background: #4b70dd;
        }

        .back-btn:hover {
            background: #3554b6;
            transform: translateY(-3px);
        }

        .print-btn {
            background: #00c853;
        }

        .print-btn:hover {
            background: #009c43;
            transform: translateY(-3px);
        }

        @media print {
            body {
                background: #fff;
                color: #000;
            }

            .back-btn,
            .print-btn {
                display: none;
            }

            .result {
                background: #fff;
                box-shadow: none;
                color: #000;
            }
        }
    </style>

</head>

<body>
    <div class="result">
        <h2>Application Received</h2>
        <p>Your submitted details are formatted below.</p>
        <p>-------------------------------------------</p>

        <div class="row">
            <div class="label">Full Name</div>
            <div class="value"><?php echo $name; ?></div>
        </div>

        <div class="row">
            <div class="label">Email</div>
            <div class="value"><?php echo $email; ?></div>
        </div>

        <div class="row">
            <div class="label">Phone</div>
            <div class="value"><?php echo $phone; ?></div>
        </div>

        <div class="row">
            <div class="label">Course</div>
            <div class="value"><?php echo $course; ?></div>
        </div>

        <div class="btn-row">
            <button onclick="window.print()" class="print-btn">Print</button>
            <a href="index.html"><button class="back-btn">Back to Form</button></a>
        </div>
    </div>

</body>

</html>