
$(document).ready(function () {

    // Switch to signup form
    $('#oksignup').click(function (e) {
        e.preventDefault();
        $('#login').addClass('reg');
        $('#signup').removeClass('reg');
    });

    // Switch to login form
    $('#oklogin').click(function (e) {
        e.preventDefault();
        $('#signup').addClass('reg');
        $('#login').removeClass('reg');
    });

    // Login API
    $('#loginForm').submit(async function (e) {
        e.preventDefault();

        const username = $('#loginUsername').val();
        const password = $('#loginPassword').val();

        try {
            const response = await fetch('/auth/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({ username, password })
            });

            const result = await response.json();

            if (!response.ok) {
                $('#loginMessage').text(result.message || 'Login failed');
                return;
            }

            $('#loginMessage').text('Login successful!');

            window.location.href = '/home.php';

        } catch (error) {
            $('#loginMessage').text('Unable to connect to authentication service.');
            console.error(error);
        }
    });

    // Signup API
    $('#signupForm').submit(async function (e) {
        e.preventDefault();

        const username = $('#signupUsername').val();
        const password = $('#signupPassword').val();
        const confirmPassword = $('#confirmPassword').val();

        if (password !== confirmPassword) {
            $('#signupMessage').text("Passwords don't match");
            return;
        }

        try {
            const response = await fetch('/auth/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({ username, password })
            });

            const result = await response.json();

            if (!response.ok) {
                $('#signupMessage').text(result.message || 'Registration failed');
                return;
            }

            $('#signupMessage').text('Registration successful! Please login.');

            $('#signupForm')[0].reset();

            setTimeout(function () {
                $('#signup').addClass('reg');
                $('#login').removeClass('reg');
            }, 1000);

        } catch (error) {
            $('#signupMessage').text('Unable to connect to authentication service.');
            console.error(error);
        }
    });

});
