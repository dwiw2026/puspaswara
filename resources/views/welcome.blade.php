<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ (isset($settings['site_title']) && strpos($settings['site_title'], 'PGRI') === false) ? $settings['site_title'] : 'Puspa Swara - Komunitas Pendengaran' }}</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Nunito:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <style>
        :root {
            --ps-blue: #0ea5e9; 
            --ps-blue-dark: #0284c7;
            --ps-teal: #14b8a6; 
            --ps-teal-hover: #0d9488;
            --ps-pink: #f472b6;
            --ps-yellow: #facc15; 
            --text-dark: #334155;
            --text-light: #64748b;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
            --bg-pastel-blue: #f0f9ff;
            --bg-pastel-teal: #f0fdfa;
        }

        body {
            font-family: 'Nunito', sans-serif;
            color: var(--text-dark);
            background-color: var(--bg-light);
            overflow-x: hidden;
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
        }

        /* Utils */
        .text-blue { color: var(--ps-blue); }
        .text-teal { color: var(--ps-teal); }
        .bg-blue { background-color: var(--ps-blue); }
        .bg-teal { background-color: var(--ps-teal); }
        .bg-pastel-blue { background-color: var(--bg-pastel-blue); }
        .bg-pastel-teal { background-color: var(--bg-pastel-teal); }
        
        .section-padding { padding: 100px 0; }
        .section-title { position: relative; display: inline-block; margin-bottom: 50px; font-weight: 800; color: var(--text-dark); }
        .section-title::after { content: ''; position: absolute; left: 50%; transform: translateX(-50%); bottom: -15px; width: 60px; height: 4px; background: var(--ps-teal); border-radius: 2px; }
        
        .section-title-left { position: relative; display: inline-block; margin-bottom: 30px; font-weight: 800; color: var(--text-dark); }
        .section-title-left::after { content: ''; position: absolute; left: 0; bottom: -15px; width: 60px; height: 4px; background: var(--ps-teal); border-radius: 2px; }

        /* Navbar */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            padding: 15px 0;
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; text-decoration: none;}
        .navbar-brand img { height: 45px; border-radius: 50%; }
        .navbar-brand span { font-weight: 800; color: var(--ps-blue); font-size: 1.6rem; font-family: 'Outfit'; letter-spacing: -0.5px; }
        .nav-link { color: var(--text-dark) !important; font-weight: 600; padding: 10px 15px !important; position: relative; }
        .nav-link::after { content: ''; position: absolute; bottom: 0; left: 15px; right: 15px; height: 3px; background: var(--ps-teal); transform: scaleX(0); transition: transform 0.3s ease; border-radius: 3px 3px 0 0; }
        .nav-link:hover::after, .nav-link.active::after { transform: scaleX(1); }
        .nav-link:hover, .nav-link.active { color: var(--ps-blue) !important; }

        /* Button Custom */
        .btn-custom { border-radius: 50px; font-weight: 700; padding: 12px 30px; transition: all 0.3s ease; letter-spacing: 0.5px; font-size: 1rem; }
        .btn-teal { background-color: var(--ps-teal); color: white; border: none; box-shadow: 0 4px 15px rgba(20, 184, 166, 0.3); }
        .btn-teal:hover { background-color: var(--ps-teal-hover); color: white; transform: translateY(-3px); box-shadow: 0 6px 20px rgba(20, 184, 166, 0.5); }
        .btn-blue { background-color: var(--ps-blue); color: white; border: none; box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3); }
        .btn-blue:hover { background-color: var(--ps-blue-dark); color: white; transform: translateY(-3px); box-shadow: 0 6px 20px rgba(14, 165, 233, 0.5); }
        .btn-outline-white { border: 2px solid white; color: white; background: transparent; }
        .btn-outline-white:hover { background-color: white; color: var(--ps-blue); transform: translateY(-3px); }

        /* Hero */
        .hero {
            position: relative;
            padding: 180px 0 120px;
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.9), rgba(20, 184, 166, 0.85)), url('https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?q=80&w=2000') center/cover fixed;
            color: white;
            overflow: hidden;
            display: flex;
            align-items: center;
            min-height: 100vh;
        }
        .hero::before { content: ''; position: absolute; bottom: -50px; left: 0; width: 100%; height: 100px; background: var(--bg-light); transform: skewY(-2deg); z-index: 1; }
        .hero-badge { background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.4); color: white; padding: 8px 20px; border-radius: 50px; font-weight: 600; font-size: 0.9rem; letter-spacing: 1px; display: inline-block; }
        .hero-title { font-size: 4rem; font-weight: 800; line-height: 1.2; letter-spacing: -1px; text-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .hero-title .highlight-yellow { color: var(--ps-yellow); }
        .hero-tagline { font-size: 1.2rem; font-weight: 400; opacity: 0.9; max-width: 600px; line-height: 1.8; }

        /* Tentang Kami */
        .tentang-img-wrapper { position: relative; display: inline-block; }
        .tentang-img-wrapper::before { content: ''; position: absolute; top: -20px; left: -20px; width: 100%; height: 100%; border: 4px solid var(--ps-teal); border-radius: 30px; z-index: 0; }
        .tentang-img { position: relative; border-radius: 30px; z-index: 1; box-shadow: 0 20px 40px rgba(0,0,0,0.1); width: 100%; max-width: 450px; object-fit: cover; aspect-ratio: 4/5; }
        .tentang-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 20px; border-left: 5px solid var(--ps-blue); }

        /* Kegiatan */
        .kegiatan-card { background: white; border-radius: 20px; padding: 40px 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: all 0.4s ease; border: 1px solid rgba(0,0,0,0.02); height: 100%; position: relative; overflow: hidden; z-index: 1;}
        .kegiatan-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, var(--ps-teal), var(--ps-blue)); opacity: 0; transition: opacity 0.4s ease; z-index: -1; }
        .kegiatan-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
        .kegiatan-card:hover::before { opacity: 1; }
        .kegiatan-card:hover h4, .kegiatan-card:hover p { color: white !important; }
        .kegiatan-icon { width: 80px; height: 80px; background: var(--bg-pastel-teal); color: var(--ps-teal); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2.2rem; margin: 0 auto 25px; transition: all 0.4s ease; }
        .kegiatan-card:hover .kegiatan-icon { background: rgba(255,255,255,0.2); color: white; transform: rotate(10deg); }

        /* Struktur Organisasi */
        .pengurus-card { background: white; border-radius: 25px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; padding: 40px 20px; transition: all 0.3s; position: relative; z-index: 1; border: 1px solid rgba(0,0,0,0.03);}
        .pengurus-card::after { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 130px; background: linear-gradient(135deg, #f0f9ff, #e0f2fe); z-index: -1; border-radius: 25px 25px 0 0;}
        .pengurus-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(14, 165, 233, 0.1); }
        .pengurus-img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 6px solid white; box-shadow: 0 10px 20px rgba(0,0,0,0.08); margin: 0 auto 20px; background: white;}
        .pengurus-jabatan { display: inline-block; background: var(--bg-pastel-blue); color: var(--ps-blue); padding: 5px 15px; border-radius: 20px; font-weight: 700; font-size: 0.85rem; margin-bottom: 15px; }

        /* Berita */
        .news-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: all 0.3s; height: 100%; display:flex; flex-direction: column; border: 1px solid rgba(0,0,0,0.03);}
        .news-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.08); }
        .news-img { width: 100%; height: 240px; object-fit: cover; transition: transform 0.5s; }
        .news-card:hover .news-img { transform: scale(1.05); }
        .news-img-wrapper { overflow: hidden; position: relative; }
        .news-date { position: absolute; top: 20px; right: 20px; background: white; color: var(--ps-blue); padding: 8px 15px; border-radius: 10px; font-weight: 700; font-size: 0.85rem; z-index: 2; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; line-height: 1.2;}
        .news-date span { display: block; font-size: 1.4rem; color: var(--text-dark); }
        .news-content { padding: 30px; flex-grow: 1; display:flex; flex-direction:column; }
        .news-title { font-size: 1.25rem; font-weight: 800; margin-bottom: 15px; line-height: 1.4; color: var(--text-dark); text-decoration: none; transition: 0.3s;}
        .news-title:hover { color: var(--ps-blue); }

        /* Galeri */
        .gallery-item { border-radius: 20px; overflow: hidden; position: relative; box-shadow: 0 5px 15px rgba(0,0,0,0.08); cursor: pointer; aspect-ratio: 4/3;}
        .gallery-img { width: 100%; height: 100%; object-fit: cover; transition: all 0.5s; }
        .gallery-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(14, 165, 233, 0.9), rgba(14, 165, 233, 0.2)); opacity: 0; transition: all 0.3s; display: flex; align-items: flex-end; padding: 30px; }
        .gallery-item:hover .gallery-overlay { opacity: 1; }
        .gallery-item:hover .gallery-img { transform: scale(1.1); }
        .gallery-title { color: white; font-weight: 700; font-size: 1.2rem; transform: translateY(20px); transition: all 0.4s; opacity: 0;}
        .gallery-item:hover .gallery-title { transform: translateY(0); opacity: 1;}

        /* Video Embed */
        .video-wrapper { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .video-wrapper iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }

        /* Testimoni */
        .testimoni-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; margin: 15px; border: 1px solid rgba(0,0,0,0.02);}
        .testimoni-icon { font-size: 3rem; color: var(--bg-pastel-blue); margin-bottom: 20px; }
        .testimoni-text { font-size: 1.1rem; font-style: italic; color: var(--text-light); margin-bottom: 30px; line-height:1.8;}
        .testimoni-author { display: flex; align-items: center; justify-content: center; gap: 15px; }
        .testimoni-author img { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 3px solid var(--bg-pastel-teal); }
        .testimoni-author h5 { margin: 0; font-size: 1.1rem; font-weight: 800; color: var(--text-dark); }
        .testimoni-author p { margin: 0; font-size: 0.85rem; color: var(--text-light); }

        /* CTA Whatsapp */
        .cta-wa { background: linear-gradient(135deg, #25D366, #128C7E); border-radius: 30px; padding: 60px 40px; color: white; position: relative; overflow: hidden; box-shadow: 0 20px 40px rgba(37, 211, 102, 0.2); }
        .cta-wa::after { content: '\f232'; font-family: 'Font Awesome 6 Brands'; position: absolute; right: -20px; bottom: -50px; font-size: 15rem; opacity: 0.1; line-height: 1; transform: rotate(-15deg); }

        /* Footer */
        footer { background-color: #0f172a; color: #cbd5e1; position: relative; padding: 80px 0 30px; }
        .footer-logo { display:flex; align-items:center; gap:10px; font-size: 1.8rem; font-weight: 800; color: white; font-family: 'Outfit'; margin-bottom: 20px;}
        .footer-logo span { color: var(--ps-blue); }
        footer h5 { color: white; margin-bottom: 25px; position: relative; padding-bottom: 10px; }
        footer h5::after { content: ''; position: absolute; bottom: 0; left: 0; width: 30px; height: 3px; background: var(--ps-teal); border-radius: 2px;}
        .footer-link { color: #94a3b8; text-decoration: none; transition: 0.3s; display: block; margin-bottom: 12px; }
        .footer-link:hover { color: white; padding-left: 5px; }
        .social-icon { width: 45px; height: 45px; background: rgba(255,255,255,0.05); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: 0.3s; margin-right: 10px; font-size: 1.2rem;}
        .social-icon:hover { background: var(--ps-blue); color: white; transform: translateY(-3px); }
        .contact-list li { margin-bottom: 15px; display: flex; align-items: flex-start; gap: 15px; color: #94a3b8; }
        .contact-list i { color: var(--ps-teal); margin-top: 5px; font-size: 1.2rem; }

        @media (max-width: 991px) {
            .hero-title { font-size: 2.8rem; }
            .hero { padding: 150px 0 80px; text-align: center; }
            .hero-tagline { margin: 0 auto; }
            .tentang-img-wrapper { margin-bottom: 50px; margin-top: 30px; text-align: center;}
            .tentang-img { max-width: 350px;}
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top" id="navbar">
        <div class="container">
            <a class="navbar-brand" href="#">
                <span class="text-dark">Puspa<span class="text-blue">Swara</span></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars fs-3 text-dark"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kegiatan">Kegiatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pengurus">Organisasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="#berita">Berita</a></li>
                </ul>
                <div class="d-none d-lg-block">
                    <a href="#komunitas" class="btn btn-custom btn-teal px-4"><i class="fab fa-whatsapp me-2"></i> Gabung Komunitas</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <header id="beranda" class="hero">
        <div class="container position-relative z-2">
            <div class="row align-items-center">
                <div class="col-lg-8" data-aos="fade-right" data-aos-duration="1000">
                    <div class="hero-badge mb-4"><i class="fas fa-hands-holding-child me-2"></i> Komunitas Tuli & Gangguan Pendengaran</div>
                    <h1 class="hero-title mb-4">Bersama Tumbuh dan Berkembang <br><span class="highlight-yellow">Tanpa Batas</span></h1>
                    <p class="hero-tagline mb-5">Puspa Swara adalah rumah yang hangat bagi orang tua, dokter, terapis, dan anak-anak hebat dengan gangguan pendengaran. Bersama-sama, kita wujudkan masa depan yang cerah melalui dukungan dan semangat tanpa henti.</p>
                    <div class="d-flex flex-wrap gap-3 justify-content-lg-start justify-content-center">
                        <a href="#tentang" class="btn btn-custom btn-teal px-5 py-3">Pelajari Lebih Lanjut <i class="fas fa-arrow-right ms-2"></i></a>
                        <a href="#kontak" class="btn btn-custom btn-outline-white px-5 py-3">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Tentang Kami -->
    <section id="tentang" class="section-padding bg-white">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 order-lg-2 mb-5 mb-lg-0 text-center text-lg-start" data-aos="fade-left">
                    <div class="tentang-img-wrapper">
                        <!-- Gunakan sambutan_image jika ada dan bukan kosong, jika tidak gunakan placeholder -->
                        <img src="{{ (isset($settings['sambutan_image']) && !empty($settings['sambutan_image'])) ? asset('storage/'.$settings['sambutan_image']) : 'https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?q=80&w=800' }}" alt="Tentang Puspa Swara" class="tentang-img">
                    </div>
                </div>
                <div class="col-lg-7 order-lg-1" data-aos="fade-right">
                    <h6 class="text-teal fw-bold text-uppercase tracking-wider mb-2">Tentang Kami</h6>
                    <h2 class="section-title-left mb-4 text-dark">Mengenal Lebih Dekat <br>Puspa Swara</h2>
                    <p class="fs-5 text-muted mb-4 d-none d-lg-block">
                        Diinisiasi oleh orang tua dan dokter dari <strong>RSAL Dr. Ramelan Surabaya</strong>, Puspa Swara lahir dari kepedulian mendalam terhadap perkembangan anak-anak dengan gangguan pendengaran.
                    </p>
                    <p class="fs-5 text-muted mb-4 d-block d-lg-none text-center">
                        Diinisiasi oleh orang tua dan dokter dari <strong>RSAL Dr. Ramelan Surabaya</strong>, Puspa Swara hadir untuk mendukung perkembangan anak-anak dengan gangguan pendengaran.
                    </p>
                    <div class="tentang-card border-left-blue">
                        <h5 class="fw-bold text-blue mb-2"><i class="fas fa-bullseye me-2"></i> Visi Kami</h5>
                        <p class="text-muted mb-0">Mewujudkan kemandirian dan kesetaraan anak dengar, sehingga mereka mampu meraih potensi terbaik di masyarakat.</p>
                    </div>
                    <div class="tentang-card shadow-sm" style="border-left: 5px solid var(--ps-teal);">
                        <h5 class="fw-bold text-teal mb-2"><i class="fas fa-hands-helping me-2"></i> Misi Kami</h5>
                        <p class="text-muted mb-0">Memberikan pendampingan komprehensif, wadah sharing informasi bagi orang tua pengguna alat bantu dengar & implan koklea, serta edukasi berkelanjutan bersama tenaga medis.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita -->
    <section id="berita" class="section-padding bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-up">
                <div>
                    <h6 class="text-teal fw-bold text-uppercase mb-2">Informasi Terbaru</h6>
                    <h2 class="section-title mb-0">Berita & Artikel</h2>
                </div>
                <div class="d-none d-md-block">
                    <a href="#" class="btn btn-outline-secondary btn-custom px-4">Lihat Semua <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>

            <div class="row g-4">
                @if(isset($news) && $news->count() > 0)
                    @foreach($news as $item)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 100 * $loop->iteration }}">
                        <div class="news-card">
                            <div class="news-img-wrapper">
                                <div class="news-date"><span>{{ $item->created_at->format('d') }}</span>{{ $item->created_at->format('M Y') }}</div>
                                <img src="{{ $item->image ? asset('storage/'.$item->image) : 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?w=800' }}" alt="{{ $item->title }}" class="news-img">
                            </div>
                            <div class="news-content">
                                <a href="#" class="news-title">{{ $item->title }}</a>
                                <p class="text-muted mb-4 line-clamp">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                                <div class="mt-auto">
                                    <a href="#" class="text-blue fw-bold text-decoration-none">Baca Selengkapnya <i class="fas fa-angle-right ms-1"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="col-12 text-center text-muted"><p>Belum ada artikel yang dipublikasikan.</p></div>
                @endif
            </div>
        </div>
    </section>

    <!-- Kegiatan Komunitas (Features) -->
    <section id="kegiatan" class="section-padding bg-pastel-blue">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h6 class="text-teal fw-bold text-uppercase mb-2">Program Kami</h6>
                <h2 class="section-title">Kegiatan Komunitas</h2>
            </div>
            
            <div class="row g-4 justify-content-center">
                @if(isset($features) && $features->count() > 0)
                    @foreach($features as $feature)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 100 * $loop->iteration }}">
                        <div class="kegiatan-card text-center">
                            <div class="kegiatan-icon"><i class="{{ $feature->icon ?? 'fas fa-heart' }}"></i></div>
                            <h4 class="fw-bold mb-3">{{ $feature->title }}</h4>
                            <p class="text-muted mb-0">{{ $feature->description }}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <!-- Fallback -->
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="kegiatan-card text-center">
                            <div class="kegiatan-icon"><i class="fas fa-users"></i></div>
                            <h4 class="fw-bold mb-3">Group Support Orang Tua</h4>
                            <p class="text-muted mb-0">Wadah diskusi dan saling menguatkan antar orang tua dalam mengasuh anak dengan gangguan pendengaran.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="kegiatan-card text-center">
                            <div class="kegiatan-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                            <h4 class="fw-bold mb-3">Edukasi & Workshop</h4>
                            <p class="text-muted mb-0">Kegiatan edukasi rutin bersama dokter THT, audiolog, dan terapis wicara untuk update informasi medis.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="kegiatan-card text-center">
                            <div class="kegiatan-icon"><i class="fas fa-puzzle-piece"></i></div>
                            <h4 class="fw-bold mb-3">Terapi Bermain Bersama</h4>
                            <p class="text-muted mb-0">Event menyenangkan untuk anak-anak melatih sensorik, motorik, dan kemampuan komunikasi secara natural.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- CTA WhatsApp -->
    <section id="komunitas" class="py-5 bg-white">
        <div class="container py-4">
            <div class="cta-wa text-center" data-aos="zoom-in">
                <h2 class="fw-bold display-6 mb-3">Mari Bergabung Bersama Kami!</h2>
                <p class="lead mb-4 opacity-100 max-w-2xl mx-auto">Dapatkan dukungan motivasi, informasi terbaru seputar kesehatan telinga anak, dan saling berbagi pengalaman dengan ratusan orang tua lainnya di Grup WhatsApp Puspa Swara.</p>
                <a href="#" class="btn btn-light btn-custom btn-lg px-5 shadow text-success"><i class="fab fa-whatsapp me-2"></i> Gabung Grup WA</a>
            </div>
        </div>
    </section>

    <!-- Struktur Organisasi (Teachers) -->
    <section id="pengurus" class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h6 class="text-teal fw-bold text-uppercase mb-2">Tim Kami</h6>
                <h2 class="section-title">Struktur Organisasi</h2>
            </div>
            
            <div class="swiper teacher-swiper py-2">
                <div class="swiper-wrapper">
                    @if(isset($teachers) && $teachers->count() > 0)
                        @foreach($teachers as $teacher)
                        <div class="swiper-slide" data-aos="fade-up" data-aos-delay="{{ 10 * $loop->iteration }}">
                            <div class="pengurus-card">
                                <img src="{{ $teacher->image ? asset('storage/'.$teacher->image) : 'https://ui-avatars.com/api/?name='.urlencode($teacher->name).'&background=random&color=0ea5e9&bold=true' }}" alt="{{ $teacher->name }}" class="pengurus-img">
                                <!-- using teacher subject as jabatan -->
                                <div class="pengurus-jabatan">{{ $teacher->subject ?? 'Pengurus' }}</div>
                                <h5 class="fw-bold mb-1 text-dark">{{ $teacher->name }}</h5>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <!-- Fallback -->
                        <div class="col-12 text-center text-muted"><p>Data pengurus belum ditambahkan.</p></div>
                    @endif
                </div>
                <!-- Pagination -->
                <div class="swiper-pagination mt-5 position-relative"></div>
            </div>
        </div>
    </section>

    <!-- Testimoni -->
    <section class="section-padding bg-pastel-teal">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h6 class="text-teal fw-bold text-uppercase mb-2">Cerita Mereka</h6>
                <h2 class="section-title">Testimoni Anggota</h2>
            </div>
            
            <div class="swiper testimoni-swiper pb-5">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="testimoni-card">
                            <i class="fas fa-quote-right testimoni-icon"></i>
                            <p class="testimoni-text">"Puspa Swara sangat membantu saya ketika pertama kali mengetahui anak saya butuh implan. Dukungan moril dari ibu-ibu lain membuat saya bangkit dan penuh harap."</p>
                            <div class="testimoni-author">
                                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=200" alt="Ibu Rina">
                                <div class="text-start">
                                    <h5>Ibu Rina</h5>
                                    <p>Orang tua pengguna Cochlear Implant</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimoni-card">
                            <i class="fas fa-quote-right testimoni-icon"></i>
                            <p class="testimoni-text">"Dokter dan terapis yang rutin mengisi edukasi sangat informatif. Kini si kecil makin percaya diri berkomunikasi di sekolah reguler."</p>
                            <div class="testimoni-author">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200" alt="Bapak Anton">
                                <div class="text-start">
                                    <h5>Bapak Anton</h5>
                                    <p>Orang tua pengguna Alat Bantu Dengar</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimoni-card">
                            <i class="fas fa-quote-right testimoni-icon"></i>
                            <p class="testimoni-text">"Grup WA-nya aktif sekali! Setiap ada pertanyaan seputar perawatan alat langsung ada yang bantu jawab. Benar-benar serasa keluarga besar."</p>
                            <div class="testimoni-author">
                                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=200" alt="Ibu Siska">
                                <div class="text-start">
                                    <h5>Ibu Siska</h5>
                                    <p>Anggota Komunitas</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- Galeri & Video Edukasi -->
    <section id="galeri" class="section-padding bg-white">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h6 class="text-teal fw-bold text-uppercase mb-2">Dokumentasi</h6>
                <h2 class="section-title">Galeri & Video Kegiatan</h2>
            </div>
            
            <div class="row g-4 mb-5">
                @if(isset($galleries) && $galleries->count() > 0)
                    @foreach($galleries as $gallery)
                    <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="{{ 100 * $loop->iteration }}">
                        <div class="gallery-item">
                            <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="gallery-img">
                            <div class="gallery-overlay">
                                <h5 class="gallery-title">{{ $gallery->title }}</h5>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="col-12 text-center text-muted"><p>Belum ada foto dalam galeri.</p></div>
                @endif
            </div>

            <!-- Video Edukasi Placeholder -->
            <div class="row justify-content-center" data-aos="fade-up">
                <div class="col-lg-8">
                    <div class="video-wrapper">
                        <!-- Placeholder Video YouTube -->
                        <iframe src="https://www.youtube.com/embed/n4sL-B09QEE" title="Video Edukasi Puspa Swara" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                    <p class="text-center mt-3 text-muted">Contoh Video: Kegiatan Edukasi Kemampuan Berbahasa & Mendengar Anak</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Lokasi & Kontak -->
    <section id="kontak" class="py-0 position-relative">
        <div class="container-fluid p-0">
            <div class="row g-0">
                <div class="col-lg-6">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.5583626154625!2d112.73587647463564!3d-7.302306171661642!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fba6338b81db%3A0xe7819c9eac1115fd!2sRSAL%20Dr.%20Ramelan%20Surabaya!5e0!3m2!1sen!2sid!4v1713459145610!5m2!1sen!2sid" width="100%" height="100%" style="border:0; min-height: 500px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="col-lg-6 bg-blue text-white d-flex align-items-center">
                    <div class="p-5 p-lg-5" data-aos="fade-left">
                        <h2 class="fw-bold mb-4">Hubungi Kami</h2>
                        <p class="mb-5 opacity-75">Ada pertanyaan seputar keanggotaan atau ingin berkolaborasi bersama Puspa Swara? Hubungi kami melalui informasi di bawah ini.</p>
                        
                        <ul class="list-unstyled contact-list mb-5">
                            <li>
                                <i class="fas fa-map-marker-alt fs-3 text-white"></i>
                                <div>
                                    <h5 class="fw-bold text-white mb-1">Alamat Sekretariat</h5>
                                    <p class="mb-0 text-white opacity-75">RSAL Dr. Ramelan Surabaya<br>Jl. Gadung No.1, Jagir, Kec. Wonokromo, Surabaya, Jawa Timur 60244</p>
                                </div>
                            </li>
                            <li>
                                <i class="fab fa-whatsapp fs-3 text-white"></i>
                                <div>
                                    <h5 class="fw-bold text-white mb-1">WhatsApp Admin</h5>
                                    <p class="mb-0 text-white opacity-75">+62 812-3456-7890</p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-envelope fs-3 text-white"></i>
                                <div>
                                    <h5 class="fw-bold text-white mb-1">Email Resmi</h5>
                                    <p class="mb-0 text-white opacity-75">halo@puspaswara.org</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-logo">
                        <span class="text-white">Puspa<span class="text-blue">Swara</span></span>
                    </div>
                    <p class="text-light mb-4 opacity-75">Komunitas dukungan dan pengembangan anak dengan gangguan pendengaran. Digagas oleh orang tua dan dokter RSAL Dr. Ramelan Surabaya.</p>
                    <div class="d-flex">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                        <a href="/admin" class="social-icon"><i class="fas fa-lock"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5>Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="#beranda" class="footer-link">Beranda</a></li>
                        <li><a href="#tentang" class="footer-link">Tentang Kami</a></li>
                        <li><a href="#kegiatan" class="footer-link">Kegiatan</a></li>
                        <li><a href="#pengurus" class="footer-link">Struktur Organisasi</a></li>
                        <li><a href="#galeri" class="footer-link">Galeri</a></li>
                    </ul>
                </div>
                <div class="col-lg-5 col-md-12">
                    <h5>Newsletter</h5>
                    <p class="opacity-75 mb-3">Dapatkan informasi terbaru mengenai jadwal edukasi, gathering, dan update artikel kesehatan langsung ke inbox Anda.</p>
                    <form class="d-flex w-100 mb-2">
                        <input type="email" class="form-control rounded-pill rounded-end-0 border-0 bg-white px-4 py-3" placeholder="Alamat Email Anda" style="min-width: 200px;">
                        <button class="btn btn-teal rounded-pill rounded-start-0 px-4 fw-bold" type="button">Subscribe</button>
                    </form>
                </div>
            </div>
            
            <div class="border-top border-secondary mt-5 pt-4 text-center opacity-50 small">
                <p>&copy; {{ date('Y') }} Puspa Swara - RSAL Dr. Ramelan Surabaya. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <script>
        // Init AOS
        AOS.init({
            once: true,
            offset: 50,
        });

        // Init Swiper for Pengurus
        var swiper = new Swiper(".teacher-swiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                576: { slidesPerView: 2, spaceBetween: 20 },
                768: { slidesPerView: 3, spaceBetween: 30 },
                992: { slidesPerView: 4, spaceBetween: 30 },
                1200: { slidesPerView: 4, spaceBetween: 40 },
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            }
        });

        // Init Swiper for Testimoni
        var swiperTestimoni = new Swiper(".testimoni-swiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            pagination: {
                el: ".testimoni-swiper .swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                768: { slidesPerView: 2, spaceBetween: 30 },
                1024: { slidesPerView: 3, spaceBetween: 30 },
            },
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            }
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.getElementById('navbar').classList.add('shadow-sm');
            } else {
                document.getElementById('navbar').classList.remove('shadow-sm');
            }
        });
    </script>
</body>
</html>
