<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include('header.php'); ?>

    <style>
        /* Global styles */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        h1, h2, h3, p {
            margin: 0;
            padding: 0;
        }

        /* Hero Section */
        .hero-section {
            background-image: url('./images/bgm-p.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 20px;
            position: relative;
            text-align: center;
        }

        .hero-content {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-title {
            font-size: 50px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 20px;
            font-weight: 300;
        }

        /* Content Section */
        .content-section {
            padding: 60px 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            background-color: #fff;
        }

        .left-column {
            flex: 1;
            padding: 20px;
            max-width: 60%;
        }

        .left-column h2 {
            font-size: 40px;
            margin-bottom: 20px;
        }

        .left-column p {
            font-size: 18px;
            line-height: 1.6;
            color: #555;
        }

        .right-column {
            flex: 1;
            padding: 20px;
            max-width: 35%;
            text-align: center;
        }

        .right-column img {
            border-radius: 0%;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            height: auto;
            transition: all 0.3s ease;
        }

        .right-column img:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        /* Compatibility Section */
        .compatibility-section {
            background-color: #CBDCEB;
            padding: 60px 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }

        .compatibility-box {
            background-color: white;
            padding: 30px;
            width: 45%;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .compatibility-box h3 {
            font-size: 28px;
            margin-bottom: 15px;
        }

        .compatibility-box p {
            font-size: 18px;
            color: #666;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        footer a {
            color: #f7f7f7;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 32px;
            }

            .hero-subtitle {
                font-size: 16px;
            }

            .content-section {
                flex-direction: column;
            }

            .left-column, .right-column {
                max-width: 100%;
                padding: 10px;
            }

            .left-column h2 {
                font-size: 24px;
            }

            .left-column p {
                font-size: 16px;
            }

            .compatibility-box {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 24px;
            }

            .hero-subtitle {
                font-size: 14px;
            }

            .content-section {
                padding: 20px 10px;
            }

            .compatibility-section {
                padding: 20px 10px;
            }

            .compatibility-box {
                padding: 20px;
            }

            .compatibility-box h3 {
                font-size: 20px;
            }

            .compatibility-box p {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title" style="color: white; font-size: 60px">Business Problems</h1>
            <p class="hero-subtitle" style="color: white; font-size: 20px;">Explore astrology's role in guiding businesses through challenges and solutions</p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="content-section">
        <div class="left-column">
            <h2 style="font-size: 40px;">Understanding Business Problems Through Astrology</h2>
            <p style="font-size: 20px;" align="justify">
                Business problems can arise due to various factors, including poor decision-making, financial challenges, or conflicts within a team. Astrology offers valuable insights into the timing of certain actions and the potential obstacles businesses may face. The positioning of planets such as Mercury (communication and commerce), Saturn (challenges and structure), and the 10th house (career and reputation) can shed light on key influences affecting business outcomes.
            </p>
            <p style="font-size: 20px;" align="justify">
                Through astrology, businesses can learn more about the strengths and weaknesses of their operations and individuals involved, how to navigate challenges, and how to plan for better financial outcomes. Astrological guidance can also provide clarity in terms of when to take risks, make important decisions, and enhance the overall success of the business.
            </p>
        </div>

        <div class="right-column">
            <img src="./images/business-p.jpg" alt="Astrology Business Problem Guidance" />
        </div>
    </section>

    <!-- Compatibility Section -->
    <section class="compatibility-section">
        <div class="compatibility-box">
            <h3 style="font-size: 40px;">Astrological Insights for Business Success</h3>
            <p style="font-size: 20px;" align="justify">
                Astrology can offer valuable insights into how the business and its key players are aligned with the energies of the planets. The study of planetary transits, the positioning of planets in the birth chart, and the timing of events can show when the business is most likely to face obstacles, and how best to navigate those challenges.
            </p>
        </div>

        <div class="compatibility-box">
            <h3 style="font-size: 40px;">Astrological Remedies for Business Growth</h3>
            <p style="font-size: 20px;" align="justify">
                Astrological remedies may include aligning business activities with favorable planetary timings, wearing specific gemstones to boost energy, or performing rituals to attract prosperity. By aligning with positive planetary influences, businesses can overcome hurdles, strengthen their foundations, and boost their chances of long-term success.
            </p>
        </div>
    </section>

    <!-- Footer Section -->
    <?php include('footer.php'); ?>

</body>

</html>
