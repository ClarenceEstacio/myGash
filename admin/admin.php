<?php
session_start();
require_once "../config/dbcon.php";
?>

<?php
if (isset($_SESSION['status']) == TRUE) {
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Project Gasolina</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Roboto', sans-serif;
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                background: url('../design/images/pxfuel.jpg') no-repeat center center fixed;
                background-size: cover;
            }

            header {
                background-color: rgba(51, 51, 51, 0.8);
                color: white;
                padding: 1em;
                text-align: center;
            }

            header h1 {
                font-family: 'Roboto', sans-serif;
                font-weight: bold;
                letter-spacing: 1px;
            }

            nav {
                background-color: rgba(68, 68, 68, 0.8);
                padding: 1em;
                text-align: center;
            }

            nav a {
                color: white;
                text-decoration: none;
                padding: 1em;
                margin: 0 1em;
            }

            nav a:hover {
                background-color: rgba(85, 85, 85, 0.8);
            }

            main {
                padding: 2em;
            }

            footer {
                background-color: rgba(51, 51, 51, 0.8);
                color: white;
                text-align: center;
                padding: 1em;
                position: fixed;
                bottom: 0;
                width: 100%;
            }

            table.table {
                background-color: rgba(0, 0, 0, 0.5);
                border-radius: 8px;
                padding: 10px;
            }

            table.table th,
            table.table td {
                color: white;
                font-family: 'Roboto', sans-serif;
            }

            table.table input {
                width: 80px;
                padding: 5px;
                border: 1px solid #ced4da;
                border-radius: 4px;
                margin-bottom: 0;
            }

            table.table button {
                padding: 10px;
                background-color: rgba(255, 255, 0, 0.8);
                color: black;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                transition: background-color 0.3s ease, color 0.3s ease;
            }

            table.table button:hover {
                background-color: white;
                color: black;
            }

            nav form {
                margin-top: 10px;
            }

            nav form input[type="submit"] {
                background-color: rgba(255, 255, 0, 0.8);
                color: black;
                border: none;
                padding: 10px 20px;
                border-radius: 4px;
                cursor: pointer;
                transition: background-color 0.3s ease, color 0.3s ease;
            }

            nav form input[type="submit"]:hover {
                background-color: white;
                color: black;
            }
        </style>
    </head>

    <body>

        <header>
            <h1>Project Gasolina - Admin Dashboard</h1>
        </header>

        <nav>
            <form action="../config/logout.php" method="POST">
                <input type="submit" value="LOGOUT">
            </form>
        </nav>

        <main>

            <div class="container mt-3">
                <table class="table table-warning table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type of Gasolina</th>
                            <th>Price</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                                
                                    <tr>
                                        <td>1</td>
                                        <td>Premium</td>
                                        <form class="gasolina-form" action="http://192.168.100.171/submit" method="POST">
                                        <td><input type="number" placeholder="Enter Price" name="nam" required /></td>
                                        <td><input type="submit" class="btn btn-warning" name="sub" /></td>
                                        <script type="text/javascript" src="main.js"></script>
                                        </form>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Unleaded</td>
                                        <form class="gasolina-form" action="http://192.168.100.171/submit" method="POST">
                                        <td><input type="number" placeholder="Enter Price" name="nam1" required /></td>
                                        <td><input type="submit" class="btn btn-warning" name="sub" /></td>
                                        <script type="text/javascript" src="main1.js"></script>
                                        </form>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Diesel</td>
                                        <form class="gasolina-form" action="http://192.168.100.171/submit" method="POST">
                                        <td><input type="number" placeholder="Enter Price" name="nam2" required /></td>
                                        <td><input type="submit" class="btn btn-warning" name="sub" /></td>
                                        <script type="text/javascript" src="main2.js"></script>
                                        </form>
                                    </tr>
                                    


                                    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var forms = document.querySelectorAll('.gasolina-form');

        forms.forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault(); // Prevent the default form submission

                var formData = new FormData(form);

                // Perform asynchronous form submission
                fetch('http://192.168.100.171/submit', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (response.ok) {
                        // Redirect to admin.php upon successful submission
                        window.location.href = 'admin.php';
                    } else {
                        console.error('Form submission failed.');
                    }
                })
                .catch(error => {
                    console.error('Error during form submission:', error);
                });
            });
        });
    });
</script>


                                
                    </tbody>
                </table>
            </div>
        </main>

        <footer>
            &copy; 2023 Project Gasolina
        </footer>

        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        

    </body>

    </html>

<?php
} else {
    $_SESSION['error'] = "YOU MUST LOGIN FIRST!";
    Header("Location: ../index.php");
}
?>
