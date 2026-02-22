<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About - Val's Beauty</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #fff0f6;
            color: #6a0dad;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            background: rgba(106, 13, 173, 0.8);
            z-index: 3;
            padding: 15px 0;
        }

        .navbar ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 40px;
        }

        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            transition: 0.3s;
        }

        .navbar ul li a:hover {
            color: #ff69b4;
        }

        /* About Content */
        .about-section {
            max-width: 900px;
            margin: 120px auto 50px; /* 120px to clear navbar */
            padding: 20px;
            text-align: center;
        }

        .about-section h1 {
            font-size: 48px;
            margin-bottom: 20px;
            color: #ff69b4;
        }

        .about-section p {
            font-size: 20px;
            line-height: 1.8;
        }

        /* WhatsApp Button */
        .btn {
            display: inline-block;
            margin-top: 30px;
            padding: 15px 30px;
            background: #ff69b4;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-size: 18px;
            transition: 0.3s ease;
        }

        .btn:hover {
            background: white;
            color: #6a0dad;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="gallery.php">Gallery</a></li>
        </ul>
    </nav>

    <!-- About Section -->
    <div class="about-section">
        <h1>About Val</h1>
        <p>
            Hi, I’m Valentine, a professional makeup artist passionate about enhancing natural beauty. 
            I specialize in Bridal, Soft Glam, Full Glam, and Traditional Makeup looks. 
            My goal is to make you feel confident, radiant, and flawless for every special occasion.
        </p>

        <a href="https://wa.me/254 743 158 988?text=Hello%20Val,%20I%20would%20like%20to%20book%20an%20appointment." 
           class="btn" target="_blank">
           Book via WhatsApp
        </a>
    </div>

</body>
</html>