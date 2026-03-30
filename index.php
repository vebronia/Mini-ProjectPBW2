<?php

require_once 'koneksi.php';

// Ambil data profile
$stmtProfile = $pdo->query("SELECT * FROM profile LIMIT 1");
$profile = $stmtProfile->fetch();

// Ambil data skills
$stmtSkills = $pdo->query("SELECT * FROM skills ORDER BY id ASC");
$skills = $stmtSkills->fetchAll();

// Ambil data kegiatan
$stmtKegiatan = $pdo->query("SELECT * FROM kegiatan ORDER BY urutan ASC");
$kegiatan = $stmtKegiatan->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio <?= htmlspecialchars($profile['nama'] ?? 'Portfolio') ?></title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Fraunces:ital,wght@0,700;1,400&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary:   #3b6fd4;
      --primary-light: #e8effd;
      --accent:    #f0a500;
      --dark:      #1a1f2e;
      --text:      #374151;
      --muted:     #6b7280;
      --bg-alt:    #f5f7ff;
      --card-bg:   #ffffff;
      --radius:    16px;
    }

    * { box-sizing: border-box; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: var(--text);
      background: #fff;
      margin: 0;
    }

    /* ── NAVBAR ── */
    .navbar {
      background: var(--dark) !important;
      padding: 14px 0;
      position: sticky;
      top: 0;
      z-index: 999;
      box-shadow: 0 2px 12px rgba(0,0,0,0.25);
    }
    .navbar-brand {
      font-family: 'Fraunces', serif;
      font-size: 1.35rem;
      letter-spacing: 0.02em;
      color: #fff !important;
    }
    .nav-link {
      color: rgba(255,255,255,0.75) !important;
      font-size: 0.9rem;
      font-weight: 600;
      transition: color 0.2s;
    }
    .nav-link:hover { color: var(--accent) !important; }

    /* ── HERO ── */
    .hero-section {
      padding: 80px 0 60px;
      background: linear-gradient(135deg, #dbeafe 0%, #ede9fe 100%);
      position: relative;
      overflow: hidden;
    }
    .hero-section::before {
      content: '';
      position: absolute;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: rgba(255,255,255,0.35);
      top: -150px; right: -150px;
      pointer-events: none;
    }
    .hero-name {
      font-family: 'Fraunces', serif;
      font-size: clamp(2rem, 5vw, 3rem);
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 6px;
    }
    .hero-subtitle {
      font-size: 1.1rem;
      color: var(--muted);
      font-weight: 500;
    }
    .hero-img {
      width: 200px; height: 200px;
      object-fit: cover;
      border-radius: 50%;
      border: 5px solid #fff;
      box-shadow: 0 12px 40px rgba(59,111,212,0.25);
      transition: transform 0.35s, box-shadow 0.35s;
    }
    .hero-img:hover {
      transform: scale(1.05);
      box-shadow: 0 20px 50px rgba(59,111,212,0.35);
    }
    .social-icon {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 22px;
      background: var(--dark);
      color: #fff !important;
      text-decoration: none;
      border-radius: 50px;
      font-size: 0.9rem;
      font-weight: 600;
      transition: background 0.3s, transform 0.2s;
      margin-top: 16px;
    }
    .social-icon:hover {
      background: var(--primary);
      transform: translateY(-2px);
    }

    /* ── SECTION TITLES ── */
    .section-title {
      font-family: 'Fraunces', serif;
      font-size: 2rem;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 8px;
    }
    .section-divider {
      width: 50px; height: 4px;
      background: var(--accent);
      border-radius: 2px;
      margin: 0 auto 36px;
    }

    /* ── ABOUT / SKILLS ── */
    .about-section {
      background: var(--bg-alt);
      padding: 72px 0;
    }
    .about-desc {
      max-width: 680px;
      margin: 0 auto 48px;
      font-size: 1.05rem;
      line-height: 1.8;
      color: var(--muted);
      text-align: center;
    }
    .skill-container { max-width: 680px; margin: auto; }
    .skill { margin-bottom: 28px; }
    .skill-name {
      font-weight: 700;
      margin-bottom: 10px;
      font-size: 1rem;
      display: flex;
      justify-content: space-between;
    }
    .skill-bar {
      background: #e2e8f0;
      border-radius: 12px;
      overflow: hidden;
      height: 26px;
    }
    .skill-progress {
      height: 100%;
      width: 0%;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: flex-end;
      padding-right: 12px;
      color: #fff;
      font-size: 0.78rem;
      font-weight: 700;
      transition: width 1.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ── KEGIATAN / CARDS ── */
    .kegiatan-section {
      padding: 72px 0;
      background: #fff;
    }
    .card-hover {
      border: none;
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: 0 2px 16px rgba(0,0,0,0.07);
      transition: transform 0.3s, box-shadow 0.3s;
      background: var(--card-bg);
      height: 100%;
    }
    .card-hover:hover {
      transform: translateY(-8px);
      box-shadow: 0 16px 40px rgba(59,111,212,0.18);
    }
    .card-img-top {
      object-fit: cover;
      height: 210px;
      width: 100%;
      transition: transform 0.5s;
    }
    .card-hover:hover .card-img-top {
      transform: scale(1.04);
    }
    .card-body {
      padding: 18px 20px;
    }
    .card-title {
      font-weight: 700;
      font-size: 0.95rem;
      color: var(--dark);
      margin-bottom: 6px;
    }
    .card-text {
      font-size: 0.87rem;
      color: var(--muted);
      margin: 0;
    }
    .card-badge {
      display: inline-block;
      background: var(--primary-light);
      color: var(--primary);
      font-size: 0.7rem;
      font-weight: 700;
      padding: 2px 10px;
      border-radius: 20px;
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    /* ── FOOTER ── */
    footer {
      background: var(--dark);
      color: rgba(255,255,255,0.55);
      text-align: center;
      padding: 22px;
      font-size: 0.85rem;
    }
    footer strong { color: #fff; }

    /* ── EMPTY STATE ── */
    .empty-state {
      text-align: center;
      padding: 40px;
      color: var(--muted);
      font-style: italic;
    }
  </style>
</head>
<body>

  <!-- ── NAVBAR ── -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="#">
        <?= htmlspecialchars($profile['nama'] ?? 'Portfolio') ?>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About Me</a></li>
          <li class="nav-item"><a class="nav-link" href="#certificates">Certificates & Dokumentasi</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ── HERO ── -->
  <section id="home" class="hero-section text-center">
    <div class="container position-relative">

      <?php if (!empty($profile['foto'])): ?>
        <img
          src="<?= htmlspecialchars($profile['foto']) ?>"
          alt="Foto <?= htmlspecialchars($profile['nama']) ?>"
          class="hero-img mb-4"
        >
      <?php endif; ?>

      <h1 class="hero-name"><?= htmlspecialchars($profile['nama'] ?? '-') ?></h1>
      <p class="hero-subtitle"><?= htmlspecialchars($profile['subtitle'] ?? '') ?></p>

      <?php if (!empty($profile['instagram_url'])): ?>
        <a
          href="<?= htmlspecialchars($profile['instagram_url']) ?>"
          target="_blank"
          rel="noopener"
          class="social-icon"
        >
          <i class="fab fa-instagram"></i>
          <?= htmlspecialchars($profile['instagram_username'] ?? $profile['instagram_url']) ?>
        </a>
      <?php endif; ?>

    </div>
  </section>

  <!-- ── ABOUT ME ── -->
  <section id="about" class="about-section">
    <div class="container">
      <h2 class="section-title text-center">About Me</h2>
      <div class="section-divider"></div>

      <?php if (!empty($profile['deskripsi'])): ?>
        <p class="about-desc"><?= nl2br(htmlspecialchars($profile['deskripsi'])) ?></p>
      <?php endif; ?>

      <h4 class="text-center fw-bold mb-4" style="color:var(--dark)">Skills &amp; Minat</h4>

      <div class="skill-container">
        <?php if (empty($skills)): ?>
          <p class="empty-state">Belum ada data skill.</p>
        <?php else: ?>
          <?php foreach ($skills as $skill): ?>
            <div class="skill">
              <div class="skill-name">
                <span><?= htmlspecialchars($skill['nama_skill']) ?></span>
              </div>
              <div class="skill-bar" data-percent="<?= (int)$skill['persentase'] ?>">
                <div class="skill-progress <?= htmlspecialchars($skill['warna']) ?>">0%</div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ── CERTIFICATES & DOKUMENTASI ── -->
  <section id="certificates" class="kegiatan-section">
    <div class="container">
      <h2 class="section-title text-center">Certificates &amp; Dokumentasi Kegiatan</h2>
      <div class="section-divider"></div>

      <?php if (empty($kegiatan)): ?>
        <p class="empty-state">Belum ada data kegiatan.</p>
      <?php else: ?>
        <div class="row g-4">
          <?php foreach ($kegiatan as $item): ?>
            <div class="col-lg-4 col-md-6 col-sm-12 d-flex align-items-stretch">
              <div class="card-hover">

                <?php if (!empty($item['gambar'])): ?>
                  <div style="overflow:hidden;">
                    <img
                      src="<?= htmlspecialchars($item['gambar']) ?>"
                      class="card-img-top"
                      alt="<?= htmlspecialchars($item['judul']) ?>"
                    >
                  </div>
                <?php endif; ?>

                <div class="card-body">
                  <span class="card-badge">Kegiatan</span>
                  <h5 class="card-title"><?= htmlspecialchars($item['judul']) ?></h5>
                  <?php if (!empty($item['deskripsi'])): ?>
                    <p class="card-text"><?= nl2br(htmlspecialchars($item['deskripsi'])) ?></p>
                  <?php endif; ?>
                </div>

              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ── FOOTER ── -->
  <footer>
    &copy; <?= date('Y') ?> <strong><?= htmlspecialchars($profile['nama'] ?? 'Portfolio') ?></strong>. All rights reserved.
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Animasi skill bar saat ter-scroll
    const animateSkills = () => {
      document.querySelectorAll('.skill-bar').forEach(bar => {
        const rect = bar.getBoundingClientRect();
        if (rect.top < window.innerHeight - 60 && !bar.dataset.animated) {
          bar.dataset.animated = 'true';
          const progress = bar.querySelector('.skill-progress');
          const target = parseInt(bar.getAttribute('data-percent'), 10);
          let count = 0;
          const step = Math.max(1, Math.floor(target / 80));
          const interval = setInterval(() => {
            count = Math.min(count + step, target);
            progress.style.width = count + '%';
            progress.textContent = count + '%';
            if (count >= target) clearInterval(interval);
          }, 18);
        }
      });
    };
    window.addEventListener('scroll', animateSkills);
    animateSkills(); // Jalankan sekali saat halaman dimuat
  </script>
</body>
</html>