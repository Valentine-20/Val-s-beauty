<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services - Val's Beauty</title>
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

        /* Services Section */
        .services-section {
            max-width: 900px;
            margin: 120px auto 50px; /* 120px to clear navbar */
            padding: 20px;
            text-align: center;
        }

        .services-section h1 {
            font-size: 48px;
            margin-bottom: 20px;
            color: #ff69b4;
        }

        .service-list {
            margin-top: 30px;
            text-align: left;
        }

        .service-item {
            display: flex;
            justify-content: space-between;
            background: white;
            padding: 15px 20px;
            margin: 10px 0;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .service-item h3 {
            color: #6a0dad;
        }

        .service-item span {
            color: #ff69b4;
            font-weight: bold;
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

    <!-- Services Section -->
    <div class="services-section">
        <h1>Our Services & Prices</h1>

        <div class="service-list">
            <div class="service-item">
                <h3>Bridal Makeup</h3>
                <span>Ksh 6,000</span>
            </div>
            <div class="service-item">
                <h3>Soft Glam</h3>
                <span>Ksh 2,500</span>
            </div>
            <div class="service-item">
                <h3>Full Glam</h3>
                <span>Ksh 3,500</span>
            </div>
            <div class="service-item">
                <h3>Traditional Glam</h3>
                <span>Ksh 4,000</span>
            </div>
        </div>

        <a href="https://wa.me/254 743 158 988?text=Hello%20Val,%20I%20would%20like%20to%20book%20a%20service." 
           class="btn" target="_blank">
           Book via WhatsApp
        </a>
    </div>

</body>
</html>