<?php require_once 'includes/auth.php'; ?>
<?php $settings = getSettings(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?= htmlspecialchars($settings['site_name'] ?? 'AI-Solutions') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">About AI-Solutions</h1>
            <p class="page-subtitle">We are a team of passionate technologists dedicated to delivering innovative software solutions that drive business success.</p>
        </div>
    </section>

    <!-- Our Story -->
    <section class="section">
        <div class="container">
            <div style="display:grid;grid-template-columns:1fr;gap:3rem;align-items:center" class="md-grid-2">
                <div>
                    <h2 class="section-title" style="text-align:left">Our Story</h2>
                    <p style="color:var(--secondary-600);margin-bottom:1rem;line-height:1.7">Founded by a team of technology enthusiasts, AI-Solutions has grown into a respected software development company serving clients across various industries. Our journey began with a simple mission: to help businesses leverage technology to achieve their goals.</p>
                    <p style="color:var(--secondary-600);margin-bottom:1rem;line-height:1.7">Today, we continue to push boundaries and explore new frontiers in software development, artificial intelligence, and cloud computing. Our commitment to excellence and innovation drives everything we do.</p>
                    <p style="color:var(--secondary-600);line-height:1.7">We believe in building long-term relationships with our clients, understanding their unique challenges, and delivering solutions that exceed expectations.</p>
                </div>
                <div style="position:relative">
                    <img src="https://images.pexels.com/photos/3182812/pexels-photo-3182812.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Our team" style="border-radius:1rem;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25)">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="section section-light">
        <div class="container">
            <div class="grid grid-2">
                <div class="card" style="padding:2rem">
                    <div class="service-icon" style="margin-bottom:1.5rem">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                    </div>
                    <h3 style="font-size:1.5rem;font-weight:700;margin-bottom:1rem">Our Mission</h3>
                    <p style="color:var(--secondary-600);line-height:1.7">To empower businesses with innovative technology solutions that drive growth, efficiency, and competitive advantage. We strive to be a trusted partner in our clients' digital transformation journey.</p>
                </div>
                <div class="card" style="padding:2rem">
                    <div class="service-icon" style="margin-bottom:1.5rem">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 1 1 7.072 0l-.548.547A3.374 3.374 0 0 0 14 18.469V19a2 2 0 1 1-4 0v-.531c0-.95-.355-1.869-1-2.545l-.548-.547z"/></svg>
                    </div>
                    <h3 style="font-size:1.5rem;font-weight:700;margin-bottom:1rem">Our Vision</h3>
                    <p style="color:var(--secondary-600);line-height:1.7">To be a leading force in the digital transformation space, recognized for our innovation, quality, and commitment to client success. We envision a world where technology enables limitless possibilities.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Core Values</h2>
                <p class="section-subtitle">The principles that guide our work</p>
            </div>
            <div class="grid grid-3">
                <?php
                $values = [
                    ['icon' => 'lightbulb', 'title' => 'Innovation', 'desc' => 'We constantly explore new technologies and approaches to deliver cutting-edge solutions.'],
                    ['icon' => 'heart', 'title' => 'Integrity', 'desc' => 'We operate with honesty, transparency, and ethical practices in all our dealings.'],
                    ['icon' => 'users', 'title' => 'Collaboration', 'desc' => 'We work closely with our clients, treating their challenges as our own.'],
                    ['icon' => 'award', 'title' => 'Excellence', 'desc' => 'We strive for excellence in every project, never compromising on quality.'],
                    ['icon' => 'clock', 'title' => 'Reliability', 'desc' => 'We deliver on our promises, meeting deadlines and exceeding expectations.'],
                    ['icon' => 'target', 'title' => 'Client Focus', 'desc' => "Our clients' success is our success. We go the extra mile to ensure satisfaction."],
                ];
                foreach ($values as $value): ?>
                <div class="service-card">
                    <div class="service-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <?php if ($value['icon'] === 'lightbulb'): ?><path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 1 1 7.072 0l-.548.547A3.374 3.374 0 0 0 14 18.469V19a2 2 0 1 1-4 0v-.531c0-.95-.355-1.87-1-2.545l-.548-.547z"/>
                            <?php elseif ($value['icon'] === 'heart'): ?><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            <?php elseif ($value['icon'] === 'users'): ?><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            <?php elseif ($value['icon'] === 'award'): ?><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>
                            <?php elseif ($value['icon'] === 'clock'): ?><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                            <?php elseif ($value['icon'] === 'target'): ?><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>
                            <?php endif; ?>
                        </svg>
                    </div>
                    <h3 class="card-title"><?= $value['title'] ?></h3>
                    <p class="card-text"><?= $value['desc'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Team -->
    <section class="section section-light">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Team</h2>
                <p class="section-subtitle">Meet the experts behind our success</p>
            </div>
            <div class="grid grid-4">
                <?php
                $team = [
                    ['name' => 'Binod Prasad Rimal', 'role' => 'CEO & Founder', 'image' => 'https://images.pexels.com/photo-2182970/pexels-photo.jpeg?auto=compress&cs=tinysrgb&w=400'],
                    ['name' => 'Sarah Chen', 'role' => 'CTO', 'image' => 'https://images.pexels.com/photo-7749094/pexels-photo-7749094.jpeg?auto=compress&cs=tinysrgb&w=400'],
                    ['name' => 'Michael Brown', 'role' => 'Lead Developer', 'image' => 'https://images.pexels.com/photo-220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=400'],
                    ['name' => 'Emily Davis', 'role' => 'UX Designer', 'image' => 'https://images.pexels.com/photo-415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=400'],
                ];
                foreach ($team as $member): ?>
                <div class="card">
                    <div style="aspect-ratio:1;background:var(--secondary-200)">
                        <img src="<?= $member['image'] ?>" alt="<?= $member['name'] ?>" style="width:100%;height:100%;object-fit:cover" onerror="this.src='https://images.pexels.com/photos/3182812/pexels-photo-3182812.jpeg?auto=compress&cs=tinysrgb&w=400'">
                    </div>
                    <div class="card-body" style="text-align:center">
                        <h3 style="font-weight:600"><?= $member['name'] ?></h3>
                        <p style="color:var(--secondary-500);font-size:0.875rem"><?= $member['role'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/chatbot.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
