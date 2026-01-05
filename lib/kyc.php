<?php if (isset($_GET["action"]) && $_GET["action"]==="digilocker") { header("Location: modules/addons/kycverification/pages/step1.php"); exit; } ?>
<?php
// Simple KYC UI – CASHFREE HOSTED ONLY
?>
<!DOCTYPE html>
<html>
<head>
    <title>KYC Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6a5acd, #7b68ee);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            width: 700px;
            text-align: center;
        }
        .cards {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }
        .card {
            flex: 1;
            padding: 30px;
            border-radius: 12px;
            color: #fff;
            text-decoration: none;
        }
        .digilocker {
            background: linear-gradient(135deg, #ff7a18, #ffb347);
        }
        .aadhaar {
            background: linear-gradient(135deg, #6a5acd, #8a7cff);
        }
        .card h3 {
            margin: 0 0 10px 0;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>🔐 KYC Verification</h2>
    <p>Choose your verification method</p>

    <div class="cards">
        <!-- DIGILOCKER -->
        <a class="card digilocker"
           href="modules/addons/kycverification/pages/step1.php">
            <h3>DigiLocker</h3>
            <p>Government verified documents</p>
        </a>

        <!-- AADHAAR -->
        <a class="card aadhaar"
           href="modules/addons/kycverification/pages/step1.php">
            <h3>Aadhaar Card</h3>
            <p>Verify using Aadhaar via DigiLocker</p>
        </a>
    </div>
</div>

</body>
</html>
