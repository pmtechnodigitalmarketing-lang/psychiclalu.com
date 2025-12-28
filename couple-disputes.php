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
            <h1 class="hero-title" style="color: white; font-size: 60px">Childless Couples</h1>
            <p class="hero-subtitle" style="color: white; font-size: 20px;">Explore astrology's role in understanding childlessness and enhancing relationships</p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="content-section">
        <div class="left-column">
            <h2 style="font-size: 40px;">Understanding Childlessness Through Astrology</h2>
            <p style="font-size: 20px;" align="justify">
                Astrology offers valuable insights into the factors that may influence a couple’s ability to conceive or face challenges related to having children. The positions of key planets, such as Saturn (representing obstacles and lessons), the Moon (linked to fertility and motherhood), and the 5th house (which governs children and creativity), can provide clues to why some couples struggle with conception.
            </p>
            <p style="font-size: 20px;" align="justify">
                By understanding the astrological influences at play, astrologers can offer guidance to childless couples, helping them navigate their emotional journeys. Astrology also explores the karmic influences that may shape a couple’s life path, offering solutions for finding peace, strengthening their relationship, and coming to terms with their unique situation.
            </p>
        </div>

        <div class="right-column">
            <img src="./images/childless-p.jpg" alt="Astrology Childless Couples Guidance" />
        </div>
    </section>

    <!-- Compatibility Section -->
    <section class="compatibility-section">
        <div class="compatibility-box">
            <h3 style="font-size: 40px;">Astrological Insights on Childlessness</h3>
            <p style="font-size: 20px;" align="justify">
                Astrology can reveal whether certain astrological factors are contributing to childlessness, such as imbalances in key houses or challenging aspects between planets. By exploring these astrological patterns, couples can gain a deeper understanding of their circumstances and find ways to cope with their emotional challenges and the uncertainty they may face.
            </p>
        </div>

        <div class="compatibility-box">
            <h3 style="font-size: 40px;">Healing Remedies and Practices for Childless Couples</h3>
            <p style="font-size: 20px;" align="justify">
                Astrological remedies may include spiritual practices like chanting specific mantras, performing rituals that promote fertility, or using healing crystals. Couples may also seek to harmonize their energies with favorable planetary alignments to ease emotional burdens and create a sense of peace and fulfillment in their relationship.
            </p>
        </div>
    </section>

    <!-- Footer Section -->
    <?php include('footer.php'); ?>

</body>

</html>
