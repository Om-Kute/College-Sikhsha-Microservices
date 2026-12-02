
<?php
session_start();
$username = isset($_SESSION['username'])
    ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8')
    : '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" type="text/css" href="Home.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="icon" type="image/x-icon" href="jagran_logo1.jpg">
    <link href="https://fonts.googleapis.com/css?family=Quicksand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <title>College Sikhsha</title>
</head>

<body>

    <nav class="navbar sticky-top navbar-expand-sm navbar-dark bg-dark">
        <a class="navbar-brand" href="home.php">
            <img src="jagran_logo1.jpg" width="30" height="30" class="d-inline-block align-top" alt="">
            College Sikhsha
        </a>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item active">
                <a class="nav-link" href="home.php">Home</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="practice.php">About Us</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="login.php">
                    Not <?php echo $username; ?>? Logout
                </a>
            </li>
        </ul>
    </nav>

    <div class="background">
        <i class="fa fa-quote-left"></i>
        <p>
            Research shows that there is only half as much variation in student
            achievement between schools as there is among classrooms in the same
            school. If you want your child to get the best education possible,
            it is actually more important to get him assigned to a great teacher
            than to a great school.
        </p>
    </div>

    <div class="background">
        <h2>College Predictor</h2>
        <br>

        <form id="predictorForm">

            <div id="center">

                <input class="ip"
                       type="number"
                       name="board"
                       id="board"
                       placeholder="Board's Percentage"
                       min="0"
                       max="100"
                       step="any"
                       required>
                <br><br>

                <input class="ip"
                       type="number"
                       name="jee"
                       id="jee"
                       placeholder="JEE Score"
                       min="0"
                       max="360"
                       step="any"
                       required>
                <br><br>

                <input class="ip"
                       type="number"
                       name="bits"
                       id="bits"
                       placeholder="BITS Score"
                       min="0"
                       step="any">
                <br><br>

                <input class="ip"
                       type="number"
                       name="srm"
                       id="srm"
                       placeholder="SRMJEEE Score"
                       min="0"
                       step="any">
                <br><br>

                <input class="ip"
                       type="number"
                       name="vit"
                       id="vit"
                       placeholder="VITEEE Score"
                       min="0"
                       step="any">
                <br><br>

                <button class="button" type="submit" id="submitBtn">
                    SUBMIT
                </button>

            </div>

        </form>
    </div>

    <!-- Prediction result will appear here -->
    <div class="background" id="predictionResult" hidden aria-live="polite">
    </div>

    <script>
        const form = document.getElementById('predictorForm');
        const resultBox = document.getElementById('predictionResult');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', async function(event) {

            event.preventDefault();

            resultBox.hidden = false;
            resultBox.replaceChildren();

            const loading = document.createElement('p');
            loading.textContent = 'Predicting your eligible colleges...';
            resultBox.appendChild(loading);

            submitBtn.disabled = true;

            const data = {
                board: document.getElementById('board').value,
                jee: document.getElementById('jee').value,
                bits: document.getElementById('bits').value,
                srm: document.getElementById('srm').value,
                vit: document.getElementById('vit').value
            };

            try {

                const response = await fetch('/college/predict', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                resultBox.replaceChildren();

                if (!response.ok) {
                    throw new Error(result.message || 'Prediction failed');
                }

                const heading = document.createElement('h2');
                heading.textContent = 'Predicted Colleges';
                resultBox.appendChild(heading);

                const message = document.createElement('p');
                message.textContent = result.message;
                resultBox.appendChild(message);

                if (result.average !== null) {
                    const average = document.createElement('p');
                    average.textContent = 'Average Score: ' +
                        Number(result.average).toFixed(2);
                    resultBox.appendChild(average);
                }

                if (result.eligible_colleges &&
                    result.eligible_colleges.length > 0) {

                    const list = document.createElement('ul');

                    result.eligible_colleges.forEach(function(college) {
                        const item = document.createElement('li');
                        item.textContent = college;
                        list.appendChild(item);
                    });

                    resultBox.appendChild(list);

                } else {
                    const noResult = document.createElement('p');
                    noResult.textContent = 'No eligible colleges found.';
                    resultBox.appendChild(noResult);
                }

            } catch (error) {

                resultBox.replaceChildren();

                const errorHeading = document.createElement('h2');
                errorHeading.textContent = 'Error';

                const errorMessage = document.createElement('p');
                errorMessage.textContent = error.message ||
                    'Unable to connect to the prediction service.';

                resultBox.appendChild(errorHeading);
                resultBox.appendChild(errorMessage);

            } finally {
                submitBtn.disabled = false;
            }

        });
    </script>

</body>
</html>
