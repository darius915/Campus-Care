<?php
session_start();
$title = "Kabarak Financial Hub – Student Financial Support";
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kabarak Financial Hub – Instant Student Support</title>

    <!-- Elegant Academic Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        :root {
            --gold: #d4af37;
            --gold-light: #f4c150;
            --purple: #4a148c;
            --dark: #0f172a;
            --light: #f8fafc;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--light);
            color: #1e293b;
            line-height: 1.7;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--dark);
        }

        /* HERO – Elegant & Trustworthy */
        .hero {
            background: linear-gradient(rgba(15,23,42,0.92), rgba(15,23,42,0.95)),
                        url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&q=80') center/cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: white;
        }
        .hero h1 {
            font-size: 4.5rem;
            line-height: 1.2;
            color: white;
        }
        .hero .lead {
            font-size: 1.4rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            opacity: 0.95;
        }
        .highlight {
            color: var(--gold-light);
            font-weight: 700;
        }
        .btn-prestige {
            background: var(--gold);
            color: #000;
            padding: 1rem 2.5rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        .btn-prestige:hover {
            background: var(--gold-light);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(212,175,55,0.3);
        }

        /* Section Styling */
        .section-title {
            font-size: 3rem;
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }
        .section-title::after {
            content: '';
            width: 100px;
            height: 4px;
            background: var(--gold);
            display: block;
            margin: 1rem auto;
            border-radius: 2px;
        }

        .feature-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.4s;
            border: 1px solid #e2e8f0;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }
        .feature-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.2rem;
        }

        .stats-grid {
            background: var(--dark);
            color: white;
            padding: 5rem 0;
        }
        .stat-number {
            font-size: 4rem;
            font-weight: 700;
            color: var(--gold-light);
        }

        .final-cta {
            background: var(--purple);
            color: white;
            padding: 6rem 0;
        }
    </style>
</head>
<body>

<!-- HERO -->
<section class="hero text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="display-3 mb-4">
                    Financial Support<br>for Kabarak Students
                </h1>
                <p class="lead">
                    Access up to <span class="highlight">KSh 20,000</span> instantly with only 
                    <span class="highlight">3% interest</span>. Designed exclusively for Kabarak University students.
                </p>
                <div class="mt-5">
                    <a href="register.php" class="btn btn-prestige btn-lg me-3">
                        Apply Now
                    </a>
                    <a href="login.php" class="btn btn-outline-light btn-lg">
                        Login to Portal
                    </a>
                </div>
                <p class="mt-4 opacity-80">
                    Trusted by over 500 students • Secure • Fast • Transparent
                </p>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="py-5">
    <div class="container py-5">
        <h2 class="section-title">Why Students Trust Us</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                    <h4>Instant Approval</h4>
                    <p>Get funds in your M-PESA within minutes of approval.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h4>Secure & Private</h4>
                    <p>Bank-level encryption. Only verified Kabarak students.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-hand-holding-heart"></i></div>
                    <h4>Fair Terms</h4>
                    <p>Only 3% interest. No hidden charges. Full transparency.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats-grid text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="stat-number">KSh 20,000</div>
                <p>Maximum Loan Amount</p>
            </div>
            <div class="col-md-3">
                <div class="stat-number">3%</div>
                <p>Interest Rate</p>
            </div>
            <div class="col-md-3">
                <div class="stat-number">500+</div>
                <p>Students Supported</p>
            </div>
            <div class="col-md-3">
                <div class="stat-number">&lt;10 min</div>
                <p>Average Approval Time</p>
            </div>
        </div>
    </div>
</section>

<!-- FINAL CTA -->
<section class="final-cta text-center">
    <div class="container">
        <h1 class="display-4 mb-4">Focus on Your Studies<br>We'll Handle the Rest</h1>
        <p class="fs-3 mb-5 opacity-90">
            Join hundreds of Kabarak students who never worry about money again.
        </p>
        <a href="register.php" class="btn btn-prestige btn-lg px-5 py-4 fs-4">
            Get Started Today
        </a>
    </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>