<?php
session_start();
// Halaman ini tidak perlu cek login agar calon customer bisa lihat-lihat dulu
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>The Wedding of Rizky & Putri</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Work+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --primary: #E68C36; --text: #444; --bg: #fdfdfd; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Work Sans', sans-serif; overflow-x: hidden; background: var(--bg); color: var(--text); padding-bottom: 80px; }
        
        /* --- TYPOGRAPHY --- */
        .font-cursive { font-family: 'Great Vibes', cursive; }
        h1 { font-size: 3.5rem; color: var(--primary); margin-bottom: 10px; line-height: 1.2; }
        h2 { font-size: 2.2rem; color: #333; margin-bottom: 20px; }
        p { line-height: 1.6; margin-bottom: 15px; font-size: 15px; }

        /* --- COVER UTAMA (BUKA UNDANGAN) --- */
        #cover-page {
            position: fixed; top: 0; left: 0; width: 100%; height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1519741497674-611481863552?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover; background-position: center;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            z-index: 9999; color: white; text-align: center;
            transition: transform 0.8s ease-in-out;
        }

        /* --- HERO BANNER STYLE --- */
        .hero-banner {
            width: 100%;            /* Lebar full kanan-kiri */
            height: 60vh;           /* Tinggi 60% dari layar HP/Laptop (Bisa diubah jadi 50vh atau 70vh) */
            object-fit: cover;      /* PENTING: Agar gambar crop otomatis & tidak gepeng */
            object-position: center;/* Fokus gambar di tengah */
            display: block;
            margin-bottom: 30px;    /* Jarak ke teks di bawahnya */
            box-shadow: 0 5px 15px rgba(0,0,0,0.1); /* Bayangan halus di bawah gambar */
            border-bottom: 5px solid #E68C36; /* List warna tema di bawah gambar */
        }

        #home p {
            max-width: 700px;       /* Batasi lebar teks agar enak dibaca */
            margin-left: auto;
            margin-right: auto;
            padding: 0 20px;        /* Jarak aman kiri kanan di HP */
            font-size: 16px;
            color: #555;
        }
        
        .btn-open {
            background: var(--primary); color: white; border: none; padding: 12px 35px;
            border-radius: 50px; font-size: 16px; cursor: pointer; margin-top: 20px;
            animation: pulse 2s infinite; font-weight: 600; letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(230, 140, 54, 0.4);
        }

        /* --- SECTIONS --- */
        section { padding: 60px 20px; text-align: center; max-width: 800px; margin: 0 auto; position: relative; }
        
        .couple-img {
            width: 160px; height: 160px; border-radius: 50%; object-fit: cover;
            border: 5px solid var(--primary); margin: 20px auto;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .card-box {
            background: white; padding: 30px; border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-top: 20px;
            border-bottom: 4px solid var(--primary);
        }

        /* --- COUNTDOWN --- */
        #countdown {
            display: flex; justify-content: center; gap: 15px; margin-top: 20px;
        }
        .time-box {
            background: var(--primary); color: white; padding: 10px; border-radius: 8px; min-width: 70px;
        }
        .time-box span { font-size: 24px; font-weight: bold; display: block; }
        .time-box small { font-size: 12px; text-transform: uppercase; }

        /* --- MUSIC CONTROL --- */
        .music-btn {
            position: fixed; bottom: 100px; right: 20px; z-index: 999;
            background: white; width: 50px; height: 50px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2); cursor: pointer; border: 2px solid var(--primary);
        }
        .music-anim { animation: spin 4s linear infinite; }

        /* --- FLOATING ORDER BUTTON --- */
        .floating-cta {
            position: fixed; bottom: 0; left: 0; width: 100%;
            background: white; padding: 15px 20px;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
            z-index: 100; display: flex; justify-content: space-between; align-items: center;
        }
        .btn-buy {
            background: #2d3436; color: white; text-decoration: none;
            padding: 12px 30px; border-radius: 8px; font-weight: bold;
            border: none; cursor: pointer; transition: 0.3s;
        }
        .btn-buy:hover { background: #000; }

        /* --- UTILS --- */
        @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .hide-cover { transform: translateY(-100%); }
    </style>
</head>
<body>

    <audio id="bg-music" loop>
        <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
    </audio>

    <div class="music-btn" onclick="toggleMusic()">
        <i class="fas fa-compact-disc fa-lg" id="music-icon" style="color: #E68C36;"></i>
    </div>

    <div id="cover-page">
        <p style="letter-spacing: 2px;">THE WEDDING OF</p>
        <h1 class="font-cursive" style="color: white;">Rizky & Putri</h1>
        <p>Sabtu, 28 Desember 2025</p>
        <br>
        <div style="background: rgba(255,255,255,0.2); padding: 15px 30px; border-radius: 10px;">
            <p style="margin:0; font-size:12px;">Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <h3 style="margin:5px 0;">Tamu Undangan</h3>
        </div>
        <button class="btn-open" onclick="bukaUndangan()">
            <i class="fas fa-envelope-open-text"></i> Buka Undangan
        </button>
    </div>

    <section id="home" style="padding: 0; padding-bottom: 40px;">
    
        <img src="https://images.unsplash.com/photo-1519741497674-611481863552?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
            class="hero-banner" 
            alt="Wedding Header">

        <div style="text-align: center;">
            
            <p data-aos="fade-up" style="font-weight: 600; color: #E68C36; font-size: 18px; margin-bottom: 10px;">
                Assalamu’alaikum Warahmatullahi Wabarakatuh
            </p>
            
            <p data-aos="fade-up" data-aos-delay="100">
                Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. 
                Ya Allah, perkenankanlah kami merangkai kasih sayang yang Kau ciptakan di antara kami.
            </p>
        </div>

    </section>

    <section id="couple" style="background: #fff8f0;">
        <h2 class="font-cursive" data-aos="zoom-in">Mempelai</h2>
        
        <div data-aos="fade-right">
            <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" class="couple-img">
            <h3 style="color:#E68C36;">Rizky Pratama, S.Kom</h3>
            <p>Putra dari Bpk. Budi & Ibu Siti</p>
            <a href="#" style="color:#333; font-size:20px;"><i class="fab fa-instagram"></i></a>
        </div>
        
        <h1 class="font-cursive" style="margin: 20px 0; font-size:4rem;">&</h1>

        <div data-aos="fade-left">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" class="couple-img">
            <h3 style="color:#E68C36;">Putri Maharani, S.E</h3>
            <p>Putri dari Bpk. Joko & Ibu Rina</p>
            <a href="#" style="color:#333; font-size:20px;"><i class="fab fa-instagram"></i></a>
        </div>
    </section>

    <section id="timer" style="background: linear-gradient(135deg, #E68C36, #f3a683); color: white;">
        <h2 class="font-cursive" style="color: white;">Menuju Hari Bahagia</h2>
        <p>Kami menantikan kehadiran para keluarga dan sahabat.</p>
        
        <div id="countdown">
            <div class="time-box"><span id="days">01</span><small>Hari</small></div>
            <div class="time-box"><span id="hours">00</span><small>Jam</small></div>
            <div class="time-box"><span id="minutes">00</span><small>Menit</small></div>
            <div class="time-box"><span id="seconds">00</span><small>Detik</small></div>
        </div>
    </section>

    <section id="event">
        <h2 class="font-cursive" data-aos="fade-up">Rangkaian Acara</h2>
        
        <div class="card-box" data-aos="flip-left">
            <h3><i class="fas fa-handshake"></i> Akad Nikah</h3>
            <hr style="border:0; border-top:1px solid #eee; margin:10px 0;">
            <p>📅 Sabtu, 28 Desember 2025</p>
            <p>⏰ Pukul 08.00 - 10.00 WIB</p>
            <p>📍 Masjid Agung Al-Azhar, Jakarta Selatan</p>
            <a href="https://goo.gl/maps/..." target="_blank" style="display:inline-block; margin-top:10px; background:#eee; padding:8px 15px; border-radius:20px; text-decoration:none; color:#333; font-size:12px;">
                <i class="fas fa-map-marker-alt"></i> Lihat Lokasi
            </a>
        </div>

        <div class="card-box" data-aos="flip-right">
            <h3><i class="fas fa-glass-cheers"></i> Resepsi</h3>
            <hr style="border:0; border-top:1px solid #eee; margin:10px 0;">
            <p>📅 Sabtu, 28 Desember 2025</p>
            <p>⏰ Pukul 11.00 - 13.00 WIB</p>
            <p>📍 Grand Ballroom Hotel Mulia</p>
            <a href="https://goo.gl/maps/..." target="_blank" style="display:inline-block; margin-top:10px; background:#eee; padding:8px 15px; border-radius:20px; text-decoration:none; color:#333; font-size:12px;">
                <i class="fas fa-map-marker-alt"></i> Lihat Lokasi
            </a>
        </div>
    </section>

    <section id="video" style="background:#000; color:white;">
        <h2 class="font-cursive" style="color:#fff;">Our Story</h2>
        <p>Momen bahagia kami dalam bingkai video.</p>
        <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:15px; border:2px solid #333;">
            <iframe style="position:absolute; top:0; left:0; width:100%; height:100%;" src="https://www.youtube.com/embed/dQw4w9WgXcQ" frameborder="0" allowfullscreen></iframe>
        </div>
    </section>

    <section id="gallery" style="background: #f4f4f4;">
        <h2 class="font-cursive">Galeri Foto</h2>
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 20px;">
            <img src="https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6" style="width:100%; height:200px; object-fit:cover; border-radius:10px;" data-aos="zoom-in">
            <img src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8" style="width:100%; height:200px; object-fit:cover; border-radius:10px;" data-aos="zoom-in">
            <img src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8" style="width:100%; height:200px; object-fit:cover; border-radius:10px;" data-aos="zoom-in">
            <img src="https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6" style="width:100%; height:200px; object-fit:cover; border-radius:10px;" data-aos="zoom-in">
        </div>
    </section>

    <section id="gift">
        <h2 class="font-cursive">Wedding Gift</h2>
        <p>Doa restu Anda merupakan karunia yang sangat berarti bagi kami. Namun jika memberi adalah ungkapan tanda kasih, Anda dapat memberi kado secara cashless.</p>
        
        <div class="card-box" style="max-width: 400px; margin: 0 auto;">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Bank_Central_Asia.svg/1200px-Bank_Central_Asia.svg.png" width="100" style="margin-bottom:15px;">
            <h3 style="font-family:monospace; font-size:24px; letter-spacing:2px;">123 456 7890</h3>
            <p>a.n Rizky Pratama</p>
            <button onclick="copyToClipboard('1234567890')" style="background:#eee; border:none; padding:8px 15px; border-radius:5px; cursor:pointer;">
                <i class="far fa-copy"></i> Salin Nomor
            </button>
        </div>
    </section>

    <div class="floating-cta">
        <div>
            <span style="font-size: 12px; color: #666; display:block;">Tertarik dengan tema ini?</span>
            <b style="color: #E68C36; font-size:16px;">Rp 400.000 (Exclusive)</b>
        </div>
        
        <form action="checkout.php" method="POST">
            <input type="hidden" name="template_id" value="99"> 
            <input type="hidden" name="nama_template" value="Elegant Minimalist (Demo)">
            <input type="hidden" name="gambar_template" value="edit1.jpg"> 
            <input type="hidden" name="tipe" value="Digital">
            <input type="hidden" name="paket" value="Exclusive">
            <input type="hidden" name="jumlah" value="1">
            <input type="hidden" name="total_harga" value="400000">

            <button type="submit" class="btn-buy">
                Pesan Sekarang <i class="fas fa-arrow-right"></i>
            </button>
        </form>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Init Animate
        AOS.init({ duration: 1000, once: true });

        // Logic Buka Undangan & Play Musik
        var audio = document.getElementById("bg-music");
        var musicIcon = document.getElementById("music-icon");
        var isPlaying = false;

        function bukaUndangan() {
            document.getElementById('cover-page').classList.add('hide-cover');
            toggleMusic(); // Otomatis play saat dibuka
        }

        function toggleMusic() {
            if (isPlaying) {
                audio.pause();
                musicIcon.classList.remove("fa-compact-disc", "music-anim");
                musicIcon.classList.add("fa-play");
            } else {
                audio.play();
                musicIcon.classList.remove("fa-play");
                musicIcon.classList.add("fa-compact-disc", "music-anim");
            }
            isPlaying = !isPlaying;
        }

        // Logic Copy Rekening
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            alert("Nomor rekening berhasil disalin!");
        }

        // Logic Countdown (Target: 28 Des 2025)
        var countDownDate = new Date("Feb 3, 2026 15:52:00").getTime();
        var x = setInterval(function() {
            var now = new Date().getTime();
            var distance = countDownDate - now;

            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("days").innerText = days;
            document.getElementById("hours").innerText = hours;
            document.getElementById("minutes").innerText = minutes;
            document.getElementById("seconds").innerText = seconds;

            if (distance < 0) {
                clearInterval(x);
                document.getElementById("countdown").innerHTML = "ACARA TELAH SELESAI";
            }
        }, 1000);
    </script>
</body>
</html>