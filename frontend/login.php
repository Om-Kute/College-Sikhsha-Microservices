
<!DOCTYPE html>
<html>
<head>
    <title>College Shiksha</title>
    <link rel="stylesheet" href="Login.css">
    <link rel="icon" href="jagran_logo1.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Quicksand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

<div>
    <div class="form" id="login">
        <div class="box">
            <h3>LOGIN</h3>

            <div class="social-container">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-google-plus"></i></a>
                <a href="#"><i class="fa fa-linkedin"></i></a>
            </div>

            <div id="loginMessage" role="alert"></div>

            <form id="loginForm">
                <input class="input" type="text" id="loginUsername"
                       name="Username" placeholder="Username" required><br>

                <input class="input" type="password" id="loginPassword"
                       name="Password" placeholder="Password" required><br>

                <input class="button" type="submit" value="LOGIN"><br>

                <a href="#" id="oksignup">Sign Up here</a> |
                <a href="#">Forgot Password?</a>
            </form>
        </div>
    </div>

    <div class="form reg" id="signup">
        <div class="box">
            <h3>SIGN UP</h3>

            <div class="social-container">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-google-plus"></i></a>
                <a href="#"><i class="fa fa-linkedin"></i></a>
            </div>

            <div id="signupMessage" role="alert"></div>

            <form id="signupForm">
                <input class="input" type="text" id="signupUsername"
                       name="Username" placeholder="Username" required><br>

                <input class="input" type="password" id="signupPassword"
                       name="Password" placeholder="Password" required><br>

                <input class="input" type="password" id="confirmPassword"
                       name="ConfirmPassword" placeholder="Confirm Password" required><br>

                <input class="button" type="submit" value="SIGN UP"><br>

                <a href="#" id="oklogin">Login Here</a>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="Login.js"></script>

</body>
</html>
