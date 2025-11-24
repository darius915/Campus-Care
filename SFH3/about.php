<?php
$title = "About – Kabarak Financial Hub";
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About – Kabarak Financial Hub</title>

    <!-- Same fonts & libraries as your working version -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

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

        /* HERO – Same as index.php */
        .hero {
            background: linear-gradient(rgba(15,23,42,0.92), rgba(15,23,42,0.95)),
                        url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&q=80') center/cover;
            min-height: 80vh;
            display: flex;
            align-items: center;
            color: white;
        }
        .hero h1 { font-size: 4.2rem; line-height: 1.2; }
        .highlight { color: var(--gold-light); font-weight: 700; }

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
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }
        .feature-icon {
            width: 90px; height: 90px;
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

        .mission-box {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            box-shadow: 0 15px 50px rgba(0,0,0,0.1);
            border-left: 6px solid var(--gold);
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
            <div class="col-lg-10" data-aos="fade-up">
                <h1 class="display-3 mb-4">About Kabarak Financial Hub</h1>
                <p class="lead fs-3 opacity-90">
                    Empowering every Kabarak student with fast, fair, and dignified financial support.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- MISSION & PROMISE -->
<section class="py-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="section-title">Our Mission</h2>
                <div class="mission-box">
                    <p class="fs-4">
                        To eliminate financial stress as a barrier to academic excellence by providing instant, ethical micro-loans exclusively to Kabarak University students.
                    </p>
                    <p class="mt-3">
                        No student should ever miss a meal, drop a semester, or beg for money because of temporary cashflow challenges.
                    </p>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2 class="section-title">Our Promise to You</h2>
                <div class="mission-box">
                    <ul class="fs-5 mt-3" style="line-height: 2.2;">
                        <li>Only <strong>3% interest</strong> — the lowest in Kenya</li>
                        <li>No hidden fees. Ever.</li>
                        <li>100% private — your parents will never know</li>
                        <li>Approval in minutes</li>
                        <li>Built by students, for students</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS – Same as index.php -->
<section class="stats-grid text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-3" data-aos="fade-up"><div class="stat-number">KSh 20,000</div><p>Maximum Loan</p></div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100"><div class="stat-number">3%</div><p>Interest Rate</p></div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="200"><div class="stat-number">500+</div><p>Students Supported</p></div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="300"><div class="stat-number">&lt;10 min</div><p>Approval Time</p></div>
        </div>
    </div>
</section>

<!-- STORY + IMAGE -->
<section class="py-5 bg-light">
    <div class="container py-5 text-center">
        <h2 class="section-title" data-aos="fade-up">Built by Students, for Students</h2>
        <p class="lead col-lg-8 mx-auto mb-5" data-aos="fade-up" data-aos-delay="100">
            We were once in your shoes — skipping meals, hiding from landlords, calling home with excuses. 
            That’s why we created the solution we wished existed.
        </p>
        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80"
             class="img-fluid rounded-4 shadow-lg" data-aos="zoom-in" alt="Kabarak students">
    </div>
</section>

<!-- FINAL CTA – Same as index.php -->
<section class="final-cta text-center">
    <div class="container">
        <h1 class="display-4 mb-4" data-aos="fade-up">Ready to Join the Movement?</h1>
        <p class="fs-3 mb-5 opacity-90" data-aos="fade-up" data-aos-delay="100">
            Take control of your finances — just like hundreds of your classmates already have.
        </p>
        <a href="register.php" class="btn btn-prestige btn-lg px-5 py-4 fs-4" data-aos="fade-up" data-aos-delay="200">
            Get Started Today
        </a>
    </div>
</section>

<!-- SCRIPTS – Exactly like your working pages -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 900,
        once: true,
        offset: 100
    });
</script>

<?php include 'footer.php'; ?>
</body>
</html>