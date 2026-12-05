

<?php
include("../config.php");

$message = "";

if(isset($_POST['save'])){

    $name     = mysqli_real_escape_string($conn,$_POST['name']);
    $phone    = mysqli_real_escape_string($conn,$_POST['phone']);
    $email    = mysqli_real_escape_string($conn,$_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO workers(name,phone,email,password,role)
            VALUES('$name','$phone','$email','$password','worker')";

    if(mysqli_query($conn,$sql)){
        $message = "<div class='success'>Worker Added Successfully</div>";
    }else{
        $message = "<div class='error'>Failed To Add Worker</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Worker</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@400;500;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:#f5f3ef;
    height:100vh;
    overflow:hidden;
}

/* Layout */

.main{
    display:grid;
    grid-template-columns:1fr 430px;
    height:100vh;
}

/* Left Side */

.left{
    background:
    linear-gradient(
    135deg,
    rgba(255,174,43,0.08),
    transparent 40%),
    #140900;

    padding:70px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:25px;
}

.dot{
    width:10px;
    height:10px;
    border-radius:50%;
    background:#ffae2b;
}

.logo span{
    color:#ffae2b;
    letter-spacing:5px;
    font-size:18px;
    font-weight:700;
}

.left h1{
    font-family:'Oswald',sans-serif;
    font-size:90px;
    line-height:0.95;
    color:white;
}

.left h1 span{
    color:#ffae2b;
}

/* Right Side */

.right{
    background:#f5f3ef;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
    border-left:1px solid #eadfce;
}

/* Form */

.form-box{
    width:100%;
    max-width:340px;
}

.back{
    text-decoration:none;
    color:#ff9800;
    font-size:14px;
    display:inline-block;
    margin-bottom:24px;
}

.title{
    margin-bottom:24px;
}

.title h2{
    font-family:'Oswald',sans-serif;
    font-size:38px;
    color:#1d1d1d;
    margin-bottom:6px;
}

.title p{
    color:#8d8174;
    font-size:14px;
}

/* Inputs */

.input-box{
    margin-bottom:14px;
}

.input-box label{
    display:block;
    margin-bottom:8px;
    color:#7f7366;
    font-size:13px;
    letter-spacing:1px;
}

.input-box input{
    width:100%;
    padding:14px;
    border-radius:16px;
    border:1px solid #e5d8c8;
    background:white;
    outline:none;
    font-size:14px;
    transition:0.3s;
}

.input-box input:focus{
    border-color:#ffae2b;
    box-shadow:0 0 0 4px rgba(255,174,43,0.12);
}

/* Password */

.password-box{
    position:relative;
}

.show-btn{
    position:absolute;
    right:15px;
    top:15px;
    color:#ff9800;
    cursor:pointer;
    font-size:12px;
    font-weight:600;
}

/* Button */

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:16px;
    background:#ffae2b;
    color:#1a1a1a;
    font-size:14px;
    font-weight:700;
    cursor:pointer;
    margin-top:6px;
    transition:0.3s;
}

button:hover{
    background:#ff9800;
}

/* Messages */

.success{
    margin-top:16px;
    background:#ebfff0;
    border:1px solid #b6e2c0;
    color:#1f7a3d;
    padding:13px;
    border-radius:14px;
    text-align:center;
    font-size:13px;
}

.error{
    margin-top:16px;
    background:#fff1f1;
    border:1px solid #efbaba;
    color:#a83b3b;
    padding:13px;
    border-radius:14px;
    text-align:center;
    font-size:13px;
}

/* Mobile */

@media(max-width:900px){

    body{
        overflow:auto;
    }

    .main{
        grid-template-columns:1fr;
        height:auto;
    }

    .left{
        padding:45px 25px 25px;
    }

    .left h1{
        font-size:52px;
    }

    .right{
        padding:25px;
        border-left:none;
        border-top:1px solid #eadfce;
    }

    .form-box{
        max-width:100%;
    }

}

</style>

</head>

<body>

<div class="main">

    <!-- LEFT -->

    <div class="left">

        <div class="logo">
            <div class=""></div>
            <H1><span>CHIEF BUILDERS & PLANNERS </span></H1>
        </div>

        <h1>
            ADD<br>
            <span>WORKER</span>
        </h1>

    </div>

    <!-- RIGHT -->

    <div class="right">

        <div class="form-box">

            <a href="dashboard.php" class="back">
                ← Dashboard
            </a>

            <div class="title">

                <h2>Add Worker</h2>

                <p>
                    Create worker account
                </p>

            </div>

            <form method="POST">

                <div class="input-box">

                    <label>FULL NAME</label>

                    <input type="text"
                           name="name"
                           placeholder="Enter full name"
                           required>

                </div>

                <div class="input-box">

                    <label>PHONE NUMBER</label>

                    <input type="text"
                           name="phone"
                           placeholder="Enter phone number"
                           required>

                </div>

                <div class="input-box">

                    <label>EMAIL ADDRESS</label>

                    <input type="email"
                           name="email"
                           placeholder="Enter email address"
                           required>

                </div>

                <div class="input-box">

                    <label>PASSWORD</label>

                    <div class="password-box">

                        <input type="password"
                               name="password"
                               id="password"
                               placeholder="Create password"
                               required>

                        <span class="show-btn"
                              onclick="togglePassword()">
                            Show
                        </span>

                    </div>

                </div>

                <button type="submit" name="save">
                    SAVE WORKER
                </button>

            </form>

            <?php echo $message; ?>

        </div>

    </div>

</div>

<script>

function togglePassword(){

    var pass = document.getElementById("password");

    if(pass.type === "password"){
        pass.type = "text";
    }else{
        pass.type = "password";
    }

}

</script>

</body>
</html>