
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>คำนวณคะแนนนักศึกษา</title>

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
    max-width:700px;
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
    font-size:34px;
    margin-bottom:10px;
}

.header p{
    font-size:18px;
    opacity:0.9;
}

.content{
    padding:40px;
}

.form-group{
    margin-bottom:25px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-size:18px;
    font-weight:bold;
    color:#1b4332;
}

.form-group input{
    width:100%;
    padding:15px;
    border:2px solid #d8f3dc;
    border-radius:15px;
    font-size:18px;
    outline:none;
    transition:0.3s;
}

.form-group input:focus{
    border-color:#52b788;
    box-shadow:0 0 10px rgba(82,183,136,0.3);
}

.btn-submit{
    width:100%;
    padding:18px;
    border:none;
    border-radius:18px;
    background:linear-gradient(135deg,#52b788,#2d6a4f);
    color:white;
    font-size:22px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

.btn-submit:hover{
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

<div class="container">

    <div class="header">
        <h1>ณัฐนิชา สกุลวงศ์ธนา เลขที่ 20</h1>
       
    </div>

    <div class="content">

        <form action="result.php" method="post">

            <div class="form-group">
                <label>กรอกกรัม</label>
                <input type="number" step="0.000000001" name="gram" required>
            </div>

            <button type="submit" class="btn-submit">
                 แปลงกรัมเป็นออนซ์
            </button>

        </form>

    </div>

    <div class="footer">
        กรัมเป็นออนซ์
    </div>

</div>

</body>
</html>