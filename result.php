
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ผลการแปลงกรัมเป็นออนซ์</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',Tahoma,sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#b7efc5,#2d6a4f);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
}

.container{
    width:100%;
    max-width:800px;
    background:#ffffff;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 20px 50px rgba(0,0,0,0.25);
}

.header{
    background:linear-gradient(135deg,#52b788,#1b4332);
    color:white;
    text-align:center;
    padding:40px;
}

.header h1{
    font-size:36px;
    margin-bottom:10px;
}

.header p{
    font-size:18px;
    opacity:0.9;
}

.content{
    padding:40px;
}

.card{
    background:#f4fff6;
    border-left:8px solid #2d6a4f;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
}

.card-title{
    font-size:18px;
    font-weight:bold;
    color:#1b4332;
    margin-bottom:10px;
}

.card-value{
    font-size:30px;
    color:#2d6a4f;
    font-weight:bold;
}

.result-box{
    background:linear-gradient(135deg,#40916c,#1b4332);
    color:white;
    text-align:center;
    padding:40px;
    border-radius:25px;
    margin-top:20px;
}

.result-box h2{
    margin-bottom:15px;
}

.result-number{
    font-size:70px;
    font-weight:bold;
}

.result-unit{
    font-size:24px;
    margin-top:10px;
}

.formula{
    margin-top:20px;
    opacity:0.9;
    font-size:15px;
}

.button-area{
    margin-top:35px;
}

.home-btn{
    display:block;
    width:100%;
    padding:22px;
    text-align:center;
    text-decoration:none;

    background:linear-gradient(135deg,#52b788,#2d6a4f);
    color:white;

    font-size:22px;
    font-weight:bold;

    border-radius:18px;

    box-shadow:0 8px 20px rgba(0,0,0,0.2);

    transition:0.3s;
}

.home-btn:hover{
    transform:translateY(-3px);
    background:linear-gradient(135deg,#40916c,#081c15);
}

.footer{
    text-align:center;
    padding:20px;
    color:#666;
    border-top:1px solid #eeeeee;
}

</style>
</head>
<body>

<?php

$gram = isset($_POST["gram"]) ? $_POST["gram"] : 0;

$ounce = $gram * 0.035274;

?>

<div class="container">

    <div class="header">
        <h1> ผลการแปลงหน่วย</h1>
        <p>Gram To Ounce Converter</p>
    </div>

    <div class="content">

        <div class="card">
            <div class="card-title">
                น้ำหนักที่คุณกรอก
            </div>

            <div class="card-value">
                <?php echo number_format($gram,2); ?> กรัม
            </div>
        </div>

        <div class="result-box">

            <h2>ผลลัพธ์ที่ได้</h2>

            <div class="result-number">
                <?php echo number_format($ounce,2); ?>
            </div>

            <div class="result-unit">
                ออนซ์ (oz)
            </div>

            <div class="formula">
                สูตรคำนวณ : กรัม × 0.035274
            </div>

        </div>

        <div class="button-area">

            <a href="index.php" class="home-btn">
                 กลับหน้าแรก
            </a>

        </div>

    </div>

    <div class="footer">
        ระบบแปลงหน่วยน้ำหนัก | Gram → Ounce
    </div>

</div>

</body>
</html>
