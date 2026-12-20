<?php
require_once 'config/database.php';

// Ambil data identitas perusahaan
$stmtInfo = $pdo->query("SELECT * FROM company_info LIMIT 1");
$info = $stmtInfo->fetch();

// Ambil data bidang usaha / layanan
$stmtServices = $pdo->query("SELECT * FROM services ORDER BY id ASC");
$services = $stmtServices->fetchAll();

// Ambil data project modifikasi
$stmtProjects = $pdo->query("SELECT * FROM projects ORDER BY year_built DESC, id DESC");
$projects = $stmtProjects->fetchAll();

// Ambil data struktur perusahaan (CEO di urutan teratas berdasarkan sort_order)
$stmtTeam = $pdo->query("SELECT * FROM team_structure ORDER BY sort_order ASC, id ASC");
$team = $stmtTeam->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($info['company_name'] ?? 'REV AUTOMOTIVE') ?> — Street JDM & Custom Aero</title>
    <!-- Google Fonts: Chakra Petch (Motorsport), Permanent Marker (Graffiti), Inter (Clean Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:ital,wght@0,600;0,700;1,700&family=Inter:wght@300;400;600;700&family=Permanent+Marker&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-wrapper">
            <a href="#" class="brand-logo">
                <span class="logo-main"><?= htmlspecialchars($info['company_name']) ?></span>
                <span class="logo-jp">レヴ・オート</span>
            </a>
            <nav class="nav-links" id="navLinks">
                <a href="#about">Latar Belakang</a>
                <a href="#services">Bidang Usaha</a>
                <a href="#projects">Projects</a>
                <a href="#team">Struktur Tim</a>
                <a href="#contact" class="btn-nav-cta">Kontak</a>
            </nav>
            <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle Menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-bg-overlay"></div>
        <div class="jp-watermark">ストリート・パフォーマンス</div>
        <div class="container hero-content">
            <div class="graffiti-badge">TOKYO STREET CULTURE // JAKARTA GARAGE</div>
            <h1 class="hero-title">
                <?= htmlspecialchars($info['company_name']) ?>
                <span class="accent-slash">//</span>
            </h1>
            <p class="hero-tagline"><?= htmlspecialchars($info['tagline']) ?></p>
            <div class="hero-actions">
                <a href="#projects" class="btn btn-primary">
                    <i class="fa-solid fa-fire"></i> LIHAT BUILD PROJECTS
                </a>
                <a href="#services" class="btn btn-outline">
                    CUSTOM BODY KIT & TUNING
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-num">45+</span>
                    <span class="stat-label">JDM BUILDS</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num">12</span>
                    <span class="stat-label">ORIGINAL AERO KITS</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num">300+</span>
                    <span class="stat-label">STREET MEMBERS</span>
                </div>
            </div>
        </div>
    </section>

    <!-- LATAR BELAKANG PERUSAHAAN -->
    <section id="about" class="section about-section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">01 // OUR ROOTS</span>
                <h2 class="section-title">LATAR BELAKANG <span class="graffiti-accent">GARASI</span></h2>
            </div>
            <div class="about-grid">
                <div class="about-story-card">
                    <div class="card-corner-accent"></div>
                    <h3>CERITA KAMI</h3>
                    <p class="story-text"><?= nl2br(htmlspecialchars($info['background_story'])) ?></p>
                    <div class="street-stamp">EST. 2019 // JDM DIVISION</div>
                </div>
                <div class="vision-mission-stack">
                    <div class="vm-card">
                        <div class="vm-icon"><i class="fa-solid fa-eye"></i></div>
                        <div>
                            <h4>VISI PERUSAHAAN</h4>
                            <p><?= htmlspecialchars($info['vision']) ?></p>
                        </div>
                    </div>
                    <div class="vm-card">
                        <div class="vm-icon"><i class="fa-solid fa-flag-checkered"></i></div>
                        <div>
                            <h4>MISI UTAMA</h4>
                            <p><?= htmlspecialchars($info['mission']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BIDANG USAHA -->
    <section id="services" class="section services-section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">02 // WHAT WE DO</span>
                <h2 class="section-title">BIDANG USAHA & <span class="graffiti-accent">LAYANAN</span></h2>
            </div>
            <div class="services-grid">
                <?php foreach ($services as $srv): ?>
                <div class="service-card">
                    <div class="service-top">
                        <div class="service-icon">
                            <i class="fa-solid <?= htmlspecialchars($srv['icon_code']) ?>"></i>
                        </div>
                        <span class="service-cat"><?= htmlspecialchars($srv['category']) ?></span>
                    </div>
                    <h3><?= htmlspecialchars($srv['title']) ?></h3>
                    <p><?= htmlspecialchars($srv['description']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- PROJECT YANG PERNAH DIBUAT -->
    <section id="projects" class="section projects-section">
        <div class="container">
            <div class="section-header flex-header">
                <div>
                    <span class="section-tag">03 // HALL OF BUILDS</span>
                    <h2 class="section-title">PROJECT <span class="graffiti-accent">MODIFIKASI</span></h2>
                </div>
                <div class="filter-bar" id="filterBar">
                    <button class="filter-btn active" data-filter="all">ALL BUILDS</button>
                    <button class="filter-btn" data-filter="Full Build">FULL BUILD</button>
                    <button class="filter-btn" data-filter="Body Kit">BODY KIT</button>
                    <button class="filter-btn" data-filter="Engine & Tuning">ENGINE & TUNING</button>
                    <button class="filter-btn" data-filter="Restomod">RESTOMOD</button>
                </div>
            </div>

            <div class="projects-grid" id="projectsGrid">
                <?php foreach ($projects as $proj): 
                    $imgPath = 'assets/uploads/' . $proj['image_url'];
                    // Fallback placeholder jika file gambar belum diupload di folder uploads
                    $displayImg = (file_exists($imgPath) && !empty($proj['image_url'])) 
                        ? $imgPath 
                        : 'https://images.unsplash.com/photo-1614200187524-dc4b892acf16?auto=format&fit=crop&w=900&q=80';
                ?>
                <article class="project-card" data-category="<?= htmlspecialchars($proj['category']) ?>">
                    <div class="project-img-wrap">
                        <img src="<?= htmlspecialchars($displayImg) ?>" alt="<?= htmlspecialchars($proj['project_name']) ?>">
                        <span class="project-year"><?= htmlspecialchars($proj['year_built']) ?></span>
                        <span class="project-badge"><?= htmlspecialchars($proj['category']) ?></span>
                    </div>
                    <div class="project-body">
                        <div class="car-model"><?= htmlspecialchars($proj['car_model']) ?></div>
                        <h3><?= htmlspecialchars($proj['project_name']) ?></h3>
                        <p class="project-desc"><?= htmlspecialchars($proj['description']) ?></p>
                        <button class="btn-spec" 
                            data-title="<?= htmlspecialchars($proj['project_name']) ?>"
                            data-car="<?= htmlspecialchars($proj['car_model']) ?>"
                            data-year="<?= htmlspecialchars($proj['year_built']) ?>"
                            data-cat="<?= htmlspecialchars($proj['category']) ?>"
                            data-specs="<?= htmlspecialchars($proj['specs']) ?>"
                            data-desc="<?= htmlspecialchars($proj['description']) ?>"
                            data-img="<?= htmlspecialchars($displayImg) ?>">
                            <i class="fa-solid fa-wrench"></i> LIHAT SPEC SHEET
                        </button>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- STRUKTUR PERUSAHAAN -->
    <section id="team" class="section team-section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">04 // COMMAND & CREW</span>
                <h2 class="section-title">STRUKTUR <span class="graffiti-accent">PERUSAHAAN</span></h2>
            </div>

            <div class="team-grid">
                <?php foreach ($team as $member): 
                    $isCeo = (stripos($member['role_title'], 'CEO') !== false || $member['sort_order'] == 1);
                    $avatarPath = 'assets/uploads/' . $member['photo_url'];
                    $displayAvatar = (file_exists($avatarPath) && !empty($member['photo_url']) && $member['photo_url'] !== 'default_avatar.jpg')
                        ? $avatarPath
                        : 'https://ui-avatars.com/api/?name=' . urlencode($member['full_name']) . '&background=FF2A3C&color=fff&size=256&bold=true';
                ?>
                <div class="team-card <?= $isCeo ? 'ceo-highlight' : '' ?>">
                    <?php if ($isCeo): ?>
                        <div class="ceo-crown"><i class="fa-solid fa-crown"></i> FOUNDER & LEADER</div>
                    <?php endif; ?>
                    <div class="team-avatar">
                        <img src="<?= htmlspecialchars($displayAvatar) ?>" alt="<?= htmlspecialchars($member['full_name']) ?>">
                    </div>
                    <span class="team-division"><?= htmlspecialchars($member['division']) ?></span>
                    <h3><?= htmlspecialchars($member['full_name']) ?></h3>
                    <div class="team-role"><?= htmlspecialchars($member['role_title']) ?></div>
                    <?php if (!empty($member['bio'])): ?>
                        <p class="team-bio"><?= htmlspecialchars($member['bio']) ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- KONTAK & FOOTER -->
    <footer id="contact" class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <h2 class="logo-main"><?= htmlspecialchars($info['company_name']) ?> <span class="logo-jp">レヴ</span></h2>
                <p><?= htmlspecialchars($info['tagline']) ?></p>
                <div class="social-links">
                    <a href="https://wa.me/<?= htmlspecialchars($info['whatsapp']) ?>" target="_blank" class="social-btn wa">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp Workshop
                    </a>
                    <a href="https://instagram.com/<?= ltrim(htmlspecialchars($info['instagram']), '@') ?>" target="_blank" class="social-btn ig">
                        <i class="fa-brands fa-instagram"></i> <?= htmlspecialchars($info['instagram']) ?>
                    </a>
                </div>
            </div>
            <div class="footer-info">
                <h4>WORKSHOP HEADQUARTERS</h4>
                <p><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($info['address']) ?></p>
                <p><i class="fa-solid fa-clock"></i> Senin - Sabtu: 10.00 - 20.00 WIB (Midnight Meet: Jumat Malam)</p>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container bottom-flex">
                <span>&copy; <?= date('Y') ?> <?= htmlspecialchars($info['company_name']) ?>. All Rights Reserved.</span>
                <a href="admin/login.php" class="admin-secret-link"><i class="fa-solid fa-lock"></i> Admin Panel</a>
            </div>
        </div>
    </footer>

    <!-- MODAL SPEC SHEET PROJECT -->
    <div class="modal-backdrop" id="specModal">
        <div class="modal-box">
            <button class="modal-close" id="closeModal"><i class="fa-solid fa-xmark"></i></button>
            <div class="modal-grid">
                <div class="modal-img">
                    <img id="mImg" src="" alt="Project Image">
                </div>
                <div class="modal-details">
                    <span class="project-badge" id="mCat">CATEGORY</span>
                    <h3 id="mTitle">PROJECT NAME</h3>
                    <p class="car-model" id="mCar">CAR MODEL (YEAR)</p>
                    <div class="spec-box">
                        <h4><i class="fa-solid fa-microchip"></i> TECHNICAL SPEC SHEET</h4>
                        <ul id="mSpecsList"></ul>
                    </div>
                    <p class="modal-desc" id="mDesc"></p>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
