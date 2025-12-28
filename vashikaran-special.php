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
            <h1 class="hero-title" style="color: white; font-size: 60px">Vashikaran Specialist</h1>
            <p class="hero-subtitle" style="color: white; font-size: 20px;">Harness the power of Vashikaran astrology to gain control over your life and relationships</p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="content-section">
        <div class="left-column">
            <h2 style="font-size: 40px;">The Power of Vashikaran in Astrology</h2>
            <p style="font-size: 20px;" align="justify">
                Vashikaran is an ancient practice in astrology that involves gaining control over someone’s mind and actions. It is often used to influence love, relationships, and other aspects of life. Astrologers believe that certain planetary positions and alignments can amplify the effects of Vashikaran, allowing an individual to gain authority over others in a peaceful and beneficial way.
            </p>
            <p style="font-size: 20px;" align="justify">
                In astrology, the influence of planets such as Venus (love and attraction), Mars (power and control), and Rahu (manipulation) play key roles in the effectiveness of Vashikaran. The 7th house (relationships) and the 5th house (romance and love) in one's natal chart are important indicators of how strong or weak one’s ability to practice Vashikaran is, as well as the potential outcome.
            </p>
        </div>

        <div class="right-column">
            <img src="./images/vashikaran-s (1).jpg" alt="Vashikaran Astrology" />
        </div>
    </section>

    <!-- Compatibility Section -->
    <section class="compatibility-section">
        <div class="compatibility-box">
            <h3 style="font-size: 40px;">Astrological Insights into Vashikaran</h3>
            <p style="font-size: 20px;" align="justify">
                Astrology helps practitioners of Vashikaran understand the deeper astrological factors that can influence their practice. By analyzing an individual’s birth chart, astrologers can identify the key planetary positions that are favorable for Vashikaran rituals and techniques. This allows them to gain the necessary understanding to ensure its success.
            </p>
        </div>

        <div class="compatibility-box">
            <h3 style="font-size: 40px;">Astrological Remedies for Vashikaran Success</h3>
            <p style="font-size: 20px;" align="justify">
                To enhance the effects of Vashikaran, astrologers recommend certain remedies such as wearing specific gemstones, performing rituals, and using mantras aligned with favorable planetary transits. These practices help strengthen the influence of planets and ensure that the Vashikaran works as intended, bringing harmony and success to one's life and relationships.
            </p>
        </div>
    </section>

    <!-- Footer Section -->
    <?php include('footer.php'); ?>

</body>

</html>
