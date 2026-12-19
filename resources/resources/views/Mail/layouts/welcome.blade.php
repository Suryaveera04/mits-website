<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic SEO Meta -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Madanapalle Institute of Technology & Science - Deemed to be University </title>
    <meta name="description" content="Madanapalle Institute of Technology & Science - Deemed to be University">
    <meta name="keywords"
        content="Madanapalle Institute of Technology & Science - Deemed to be University, Madanapalle Institute of Technology & Science University, Madanapalle, Deemed University, MMadanapalle Institute of Technology & Science Autonomous, Engineering College, Andhra Pradesh, Education, Admissions, Research">
    <meta name="author" content="Madanapalle Institute of Technology & Science - Deemed to be University">

    <!-- Canonical URL -->
    <link rel="canonical" href="https://mits.ac.in/">

    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="Madanapalle Institute of Technology & Science - Deemed to be University">
    <meta property="og:description"
        content="Explore our journey from an affiliated college to an autonomous institution — now Madanapalle Institute of Technology & Science proudly stands as a Deemed to be University.">
    <meta property="og:image" content="https://mits.ac.in/images/lgmits.jfif">
    <meta property="og:url" content="https://mits.ac.in/">
    <meta property="og:type" content="website">
    <meta property="og:updated_time" content="2025-10-08T12:00:00+05:30" />

    <!-- Twitter Meta -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Madanapalle Institute of Technology & Science - Deemed to be University">
    <meta name="twitter:description"
        content="Explore the journey of Madanapalle Institute of Technology & Science - From Autonomous Institution to Deemed to be University">
    <meta name="twitter:image" content="https://mits.ac.in/images/lgmits.jfif">

    <!-- Preconnect & Prefetch -->
    <link rel="preconnect" href="https://mits.ac.in">
    <link rel="dns-prefetch" href="https://mits.ac.in">

    <!-- Preload Hero Image (WebP) -->
    <link rel="preload" as="image" href="https://mits.ac.in/mm.webp">

    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            color: #fff;
            background-color: #000;
            line-height: 1.6;
        }

        /* Header */
        header {
            width: 100%;
            text-align: center;
            padding: 10px 0;
            background-color: #fff;
            position: relative;
            z-index: 2;
        }

        header img {
            max-width: 600px;
            width: 100%;
            height: auto;
        }

        /* Announcement ticker */
        .announcement {
            overflow: hidden;
            white-space: nowrap;
            background-color: #fff;
            color: #990000;
            font-weight: bold;
            padding: 0px 0;
            /* Increased padding for more height */
        }

        .announcement p {
            display: inline-block;
            padding-left: 100%;
            animation: ticker 30s linear infinite;
            font-size: 1.2rem;
            /* 🔥 Increased font size */
            line-height: 1.4;
        }

        @keyframes ticker {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        /* Hero background container with picture fallback */
        .background-container {
            position: relative;
            width: 100%;
            min-height: calc(100vh - 120px);
            overflow: hidden;
        }

        .background-container picture,
        .background-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
        }

        .overlay-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .overlay {
            position: absolute;
            top: 42%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 20px;
            max-width: 900px;
            z-index: 2;
        }

        .overlay h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
            animation: slideDown 1s ease-out;
        }

        .overlay h2 {
            font-size: 1.3rem;
            line-height: 1.8;
            margin-bottom: 30px;
            font-weight: 400;
            animation: fadeIn 2s ease-in;
        }

        .btn-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn-group a {
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 40px;
            background: linear-gradient(135deg, #ffcc00, #ff9900);
            color: #000;
            font-weight: bold;
            font-size: 1rem;
            transition: all 0.4s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            text-align: center;
        }

        .btn-group a:hover {
            background: linear-gradient(135deg, #00ffcc, #0099ff);
            color: #fff;
            transform: translateY(-5px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.6);
        }

        @keyframes slideDown {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Footer Links for internal/external linking */
        footer {
            background: #111;
            text-align: center;
            padding: 20px;
            color: #ccc;
            font-size: 0.9rem;
        }

        footer a {
            color: #00ccff;
            text-decoration: none;
            margin: 0 10px;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .overlay h1 {
                font-size: 2rem;
            }

            .overlay h2 {
                font-size: 1rem;
            }

            .btn-group a {
                padding: 12px 20px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            header img {
                max-width: 280px;
            }

            .announcement p {
                font-size: 1rem;
            }

            .overlay {
                top: 45%;
                padding: 15px;
            }

            .overlay h1 {
                font-size: 1.6rem;
                margin-bottom: 12px;
            }

            .overlay h2 {
                font-size: 0.9rem;
                margin-bottom: 20px;
                line-height: 1.4;
            }

            .btn-group {
                gap: 12px;
                flex-direction: column;
            }

            .btn-group a {
                padding: 10px 20px;
                font-size: 0.85rem;
                border-radius: 30px;
            }
        }
    </style>
</head>

<body>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-J9BB0FB83B"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-J9BB0FB83B');
    </script>

    <!-- Header with Logo -->
    <header role="banner">
        <img src="https://mits.ac.in/images/lgmits.jfif" alt="MITS Deemed to be University Logo" loading="lazy"
            width="600" height="120">
        <div class="announcement" aria-label="Important announcement">
            <p>Madanapalle Institute of Technology & Science is now MITS Deemed to be University.</p>
        </div>
    </header>

    <!-- Background Image with WebP + JPG fallback -->
    <main class="background-container" role="main">
        <picture>
            <source srcset="https://mits.ac.in/mm.webp" type="image/webp">
            <img src="https://mits.ac.in/mm.JPG" alt="MITS Campus Main Building" loading="lazy">
        </picture>

        <div class="overlay-background" aria-hidden="true"></div>

        <section class="overlay">
            <h1>Our Journey of Growth</h1>
            <h2>
                From an Affiliated College to an Autonomous Institution,<br>
                Now we proudly stand as MITS Deemed to be University.<br><br>
                Explore both our Legacy and Future.
            </h2>
            <div class="btn-group" role="navigation">
                <a href="https://mits.ac.in/university" target="_blank" rel="noopener noreferrer"
                    title="Visit Madanapalle Institute of Technology & Science - Deemed to be University">MITS <br>
                    Deemed to be University</a>
                <a href="https://mits.ac.in/ugc-autonomous" target="_blank" rel="noopener noreferrer"
                    title="Visit Madanapalle Institute of Technology & Science - Autonomous Institution">MITS <br>
                    Autonomous Institution</a>
            </div>
        </section>
    </main>

    <!-- Footer: Added Internal & External Links -->
    <!-- <footer>
        <p>Learn more:
            <a href="https://mits.ac.in/about" title="About MITS">About Us</a> |
            <a href="https://mits.ac.in/admissions" title="MITS Admissions">Admissions</a> |
            <a href="https://www.ugc.ac.in" target="_blank" rel="noopener noreferrer">UGC</a> |
            <a href="https://www.aicte-india.org" target="_blank" rel="noopener noreferrer">AICTE</a>
        </p>
        <p>&copy; 2025 MITS Deemed to be University. All Rights Reserved.</p>
    </footer> -->

    <!-- Structured Data for SEO -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "CollegeOrUniversity",
            "name": "Madanapalle Institute of Technology & Science - Deemed to be University",
            "url": "https://mits.ac.in",
            "logo": "https://mits.ac.in/images/lgmits.jfif",
            "sameAs": [
                "https://www.facebook.com/mitscollegeofficial",
                "https://twitter.com/mitscollege",
                "https://www.linkedin.com/school/mitscollege"
            ],
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Angallu, Madanapalle",
                "addressLocality": "Madanapalle",
                "addressRegion": "Andhra Pradesh",
                "postalCode": "517325",
                "addressCountry": "IN"
            }
        }
    </script>
</body>

</html>