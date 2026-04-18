<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KWARA STATE CIVIL SERVICE COMMISSION - CBT EXAM NOTIFICATION</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fafafa;
            color: #2c3e50;
            line-height: 1.6;
        }

        /* Navigation */
        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .logo-text {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .logo-text span {
            color: #0b1e3c;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #0b1e3c;
        }

        .login-btn {
            background: #0b1e3c;
            color: white !important;
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            transition: all 0.3s !important;
        }

        .login-btn:hover {
            background: #0b1e3c;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 4rem 2rem;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
        }

        .hero h1 {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .hero h2 {
            font-size: 1.3rem;
            color: #0b1e3c;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .hero p {
            color: #6c757d;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Main Content */
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }

        /* Section Styles */
        .section {
            margin-bottom: 2rem;
            background: #ffffff;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            overflow: hidden;
            transition: box-shadow 0.3s;
        }

        .section:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .section-header {
            background: #ffffff;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }

        .section-header h3 {
            font-size: 1.2rem;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header h3 i {
            color: #0b1e3c;
            font-size: 1.1rem;
        }

        .section-content {
            padding: 1.5rem;
        }

        /* Instructions */
        .instruction-steps {
            list-style: none;
            padding-left: 0;
        }

        .instruction-steps li {
            margin-bottom: 0.8rem;
            padding-left: 1.5rem;
            position: relative;
            color: #4a5568;
        }

        .instruction-steps li:before {
            content: "▹";
            color: #0b1e3c;
            position: absolute;
            left: 0;
        }

        .instruction-steps ol {
            margin-top: 0.5rem;
            padding-left: 2rem;
        }

        .instruction-steps ol li {
            margin-bottom: 0.5rem;
        }

        /* Document List */
        .document-list {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            margin-top: 1rem;
        }

        .document-list li {
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            border-left: 3px solid #0b1e3c;
            font-weight: 500;
            color: #2c3e50;
        }

        /* Requirement List */
        .requirement-list {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1rem;
        }

        .requirement-list li {
            background: #f8f9fa;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #2c3e50;
        }

        .requirement-list li i {
            color: #0b1e3c;
        }

        /* Centres List */
        .centres-list {
            list-style: none;
            margin-top: 1rem;
        }

        .centres-list li {
            margin-bottom: 0.8rem;
            padding-left: 1.5rem;
            position: relative;
            color: #4a5568;
        }

        .centres-list li:before {
            content: "📍";
            position: absolute;
            left: 0;
        }

        /* Important Notes */
        .important-notes {
            background: #fff9ef;
            border-left: 4px solid #0b1e3c;
            padding: 1rem 1.5rem;
            margin: 1rem 0;
            border-radius: 8px;
        }

        .important-notes ul {
            list-style: none;
            margin-top: 0.5rem;
        }

        .important-notes ul li {
            margin-bottom: 0.5rem;
            padding-left: 1.5rem;
            position: relative;
            color: #7f8c8d;
        }

        .important-notes ul li:before {
            content: "⚠️";
            position: absolute;
            left: 0;
        }

        /* Deadline */
        .deadline {
            background: #0b1e3c;
            color: white;
            text-align: center;
            padding: 0.8rem;
            border-radius: 8px;
            font-weight: 600;
            margin: 1rem 0;
        }

        /* Contact Info */
        .contact-info {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            text-align: center;
            margin-top: 2rem;
        }

        .contact-info h4 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .contact-info p {
            margin-bottom: 0.5rem;
            color: #4a5568;
        }

        .contact-info i {
            color: #0b1e3c;
            margin-right: 8px;
        }

        /* Link Button */
        .portal-link {
            display: inline-block;
            background: #0b1e3c;
            color: white;
            padding: 0.7rem 1.8rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            margin: 1rem 0;
            transition: all 0.3s;
        }

        .portal-link:hover {
            background: #0b1e3c;
            transform: translateY(-2px);
        }

        /* Footer */
        .footer {
            background: #2c3e50;
            color: #ecf0f1;
            text-align: center;
            padding: 2rem;
            margin-top: 2rem;
            font-size: 0.85rem;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav-links {
                gap: 1rem;
            }
            
            .hero h1 {
                font-size: 1.5rem;
            }
            
            .hero h2 {
                font-size: 1.1rem;
            }
            
            .container {
                padding: 2rem 1rem;
            }
            
            .section-header h3 {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>

<!-- Navigation -->
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <img src="https://via.placeholder.com/50" alt="KWCSC Logo">
            <div class="logo-text">KWARA STATE <span>CIVIL SERVICE COMMISSION</span></div>
        </div>

        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#procedure">Procedure</a>
            <a href="#centres">Centres</a>
            <a href="/login" class="login-btn">Portal</a>
        </div>
    </div>
</nav>


<!-- HERO -->
<section id="home" class="hero">
    <h1>KWARA STATE CIVIL SERVICE COMMISSION</h1>
    <h2>2025 CBT-BASED PROMOTION EXAM NOTIFICATION</h2>

    <p>
        This is to inform all affected officers in the state civil service that the year 2025 Promotion Examination
        for officers on Grade Levels 07 to 17 is now CBT-based in line with the state government policy on e-governance.
    </p>
</section>


<div class="container">

    <!-- PROCEDURE -->
    <div id="procedure" class="section">
        <div class="section-header">
            <h3><i class="fas fa-laptop"></i> Procedure</h3>
        </div>

        <div class="section-content">
            <ul class="instruction-steps">
                <li>All qualified candidates are to visit the official portal to confirm registration and print examination slip.</li>

                <li>
                    Login with your PSN on:
                    <br>
                    <a class="portal-link" href="https://kwaracsc.ng" target="_blank">
                        <i class="fas fa-external-link-alt"></i> https://kwaracsc.ng
                    </a>
                </li>

                <li>Fill in all required information correctly.</li>

                <li>
                    Click print to generate your examination slip and take note of all details on it.
                </li>

                <li>
                    For any complaint: send a mail to
                    <strong>………………..@gmail.com</strong>
                </li>
            </ul>

            <div class="deadline">
                Portal opens on …………… and closes on …………… 2026
            </div>
        </div>
    </div>


    <!-- CBT CENTRES -->
    <div id="centres" class="section">
        <div class="section-header">
            <h3><i class="fas fa-map-marker-alt"></i> Approved CBT Examination Centres</h3>
        </div>

        <div class="section-content">
            <p>Approved CBT Examination Centres include:</p>

            <ul class="centres-list">
                <li>………………………………………………………………..</li>
                <li>………………………………………………………………..</li>
                <li>………………………………………………………………..</li>
            </ul>
        </div>
    </div>


    <!-- IMPORTANT NOTES -->
    <div class="section">
        <div class="section-header">
            <h3><i class="fas fa-exclamation-triangle"></i> Please Note the Following</h3>
        </div>

        <div class="section-content">
            <div class="important-notes">
                <ul>
                    <li>Arrive at the CBT venue one hour before your scheduled time.</li>

                    <li>Phones and electronic devices will not be permitted in the examination hall.</li>

                    <li>Bags and other similar items will not be allowed in the examination hall.</li>

                    <li>No impersonation. Any offender will be handed over to security agencies and disciplined accordingly.</li>

                    <li>Strict compliance is required. Non-compliance may lead to disqualification.</li>
                </ul>
            </div>
        </div>
    </div>


    <!-- CONTACT -->
    <div class="contact-info">
        <h4><i class="fas fa-envelope"></i> For Enquiries</h4>

        <p>Email: <strong>………………..@gmail.com</strong></p>

        <p>
            <i class="fab fa-whatsapp"></i>
            WhatsApp: <strong>07063458249</strong> (9:00 AM – 5:00 PM)
        </p>
    </div>

</div>


<!-- FOOTER -->
<footer class="footer">
    <p>© 2025 Kwara State Civil Service Commission. All Rights Reserved.</p>
    <p style="margin-top: 0.5rem; font-size: 0.75rem; opacity: 0.7;">
        🔒 Official Communication | Authorized Personnel Only
    </p>
</footer>


<!-- JS (UNCHANGED FUNCTIONALITY) -->
<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    window.addEventListener('scroll', function () {
        const navbar = document.querySelector('.navbar');
        navbar.style.boxShadow = window.scrollY > 50
            ? '0 2px 20px rgba(0,0,0,0.08)'
            : '0 2px 10px rgba(0,0,0,0.05)';
    });
</script>

</body>
</html>