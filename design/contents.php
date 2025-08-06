
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Gasolina</title>
    <!-- Add the Bootstrap CSS link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background: linear-gradient(45deg, black, yellow);
            background-size: 400% 400%;
            animation: gradientAnimation 10s ease infinite;
            background-color: #f2f2f2; /* Light gray background */
        }

        @keyframes gradientAnimation {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        header {
            background-color: rgba(51, 51, 51, 0.8); /* Slight transparency */
            color: white;
            padding: 1em;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid #666; /* Add a subtle border */
        }

        nav {
            background-color: rgba(85, 85, 85, 0.8); /* Slight transparency */
            padding: 1em;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid #777; /* Add a subtle border */
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 1em;
            margin: 0 1em;
        }

        /* Updated login button style with a yellow background */
        nav button {
            background: yellow;
            border: none;
            color: black;
            padding: 1em 2em;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        nav button:hover {
            background: #ffcc00; /* Lighter shade of yellow on hover */
        }

        main {
            color: white;
            background-color: rgba(0, 0, 0, 0.2);
            /* Center the content within main using flexbox */
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center; /* Center the text horizontally */
            height: 100vh; /* Set the height to 100% of the viewport height */
            justify-content: center; /* Center the text vertically */
        }

        main h2 {
            padding: 1em;
            border: 2px solid white;
            border-radius: 8px; /* Adjust the border-radius as needed for a more rounded appearance */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        footer {
            background-color: rgba(51, 51, 51, 0.8); /* Slight transparency */
            color: white;
            text-align: center;
            padding: 1em;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        /* Updated login modal style with a gradient background */
        .modal-content {
            background: linear-gradient(45deg, black, yellow);
            border: none;
            color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        /* Updated modal buttons style with a yellow background */
        .modal-content button {
            background: yellow;
            border: none;
            color: black;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .modal-content button:hover {
            background: #ffcc00; /* Lighter shade of yellow on hover */
        }

        /* Updated close button style with a black background and white text */
        .modal-content .btn-secondary {
            background: black;
            color: white;
            border: none;
        }
    </style>
</head>

<body>

    <header>
        <h1>Project Gasolina</h1>
    </header>

    <nav>
        <!-- Modified the login button to trigger a modal -->
        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#loginModal">LOGIN</button>
    </nav>

    <main>
        <h2>Welcome to Project Gasolina</h2>
        <p>HCC BSCpE - 4A Final Project</p>
    </main>

    <footer>
        &copy; 2023 Project Gasolina
    </footer>

    <!-- Add the Bootstrap JS and Popper.js scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Example Modal (Replace this with your actual login modal) -->
    <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login Modal</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Add your login form or content here -->
                    <form action="config/data.php" method="POST">
                        <div class="mb-3 mt-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="pwd" class="form-label">Password:</label>
                            <input type="password" class="form-control" id="password" placeholder="Enter password" name="password" required>
                        </div>
                        <div class="form-check mb-3">
                            <label class="form-check-label">
                                <input class="form-check-input" type="checkbox" name="remember"> Remember me
                            </label>
                        </div>
                                        <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">LOGIN</button>
                    <!-- Add any additional buttons or actions here -->
                </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
