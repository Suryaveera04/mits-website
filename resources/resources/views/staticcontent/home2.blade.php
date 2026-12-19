<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MITS Landing Page</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: Arial, sans-serif;
        }

        /* Full width header */
        header {
            width: 100%;
            background: #fff;
            text-align: center;
            padding: 5px 0;
            /* smaller padding */
            border-bottom: 2px solid #990000;
            /* clean underline instead of shadow */
        }

        header img {
            max-height: 90px;
            /* restrict logo height */
            width: auto;
        }

        /* Background section */
        .bg {
            background: url('https://mits.ac.in/mm.JPG') no-repeat center center/cover;
            height: calc(100vh - 120px);
            /* full height minus header */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            text-align: center;
        }

        /* Overlay */
        /* .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 0;
        } */

        /* Buttons */
        .buttons {
            display: flex;
            gap: 30px;
            position: relative;
            z-index: 1;
        }

        .buttons a {
            padding: 15px 40px;
            background-color: #990000;
            color: #fff;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .buttons a:hover {
            background-color: #b30000;
            transform: scale(1.05);
        }
    </style>
</head>

<body>
    <!-- Header with logo -->
    <header>
        <img src="https://mits.ac.in/images/lg.jfif" alt="MITS Logo">
    </header>

    <!-- Background with buttons -->
    <div class="bg">
        <div class="overlay"></div>
        <div class="buttons">
            <a href="https://mits.ac.in/university">MITS <br> Deemed to be University</a>
            <a href="https://mits.ac.in">MITS <br>Autonomous Institution</a>
        </div>
    </div>
</body>

</html>