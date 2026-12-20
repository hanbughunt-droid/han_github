-- Membuat Database
CREATE DATABASE IF NOT EXISTS rev_automotive;
USE rev_automotive;

-- 1. Tabel Identitas & Latar Belakang Perusahaan
CREATE TABLE company_info (
    id INT PRIMARY KEY AUTO_INCREMENT,
    company_name VARCHAR(100) NOT NULL,
    tagline VARCHAR(255) NOT NULL,
    background_story TEXT NOT NULL,
    vision TEXT NOT NULL,
    mission TEXT NOT NULL,
    address VARCHAR(255) NOT NULL,
    whatsapp VARCHAR(30) NOT NULL,
    instagram VARCHAR(100) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Tabel Bidang Usaha (Layanan & Custom Body Kit)
CREATE TABLE services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    icon_code VARCHAR(50) DEFAULT 'fa-car',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel Portofolio / Project yang Pernah Dibuat
CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_name VARCHAR(150) NOT NULL,
    car_model VARCHAR(100) NOT NULL,
    category ENUM('Body Kit', 'Engine & Tuning', 'Full Build', 'Restomod') NOT NULL,
    year_built YEAR NOT NULL,
    specs TEXT NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(255) DEFAULT 'default_car.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Tabel Struktur Perusahaan
CREATE TABLE team_structure (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    role_title VARCHAR(100) NOT NULL,
    division VARCHAR(100) NOT NULL,
    bio VARCHAR(255),
    photo_url VARCHAR(255) DEFAULT 'default_avatar.jpg',
    sort_order INT DEFAULT 99
);

-- 5. Tabel Admin Panel Login
CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL
);

-- ==========================================
-- DATA AWAL (DUMMY KHAYALAN REV AUTOMOTIVE)
-- ==========================================

INSERT INTO company_info (company_name, tagline, background_story, vision, mission, address, whatsapp, instagram) VALUES (
    'REV AUTOMOTIVE',
    'BORN ON THE STREETS, ENGINEERED FOR THE TRACK.',
    'Berawal dari sekumpulan pecinta mobil JDM dan sport yang sering berkumpul di sudut jalanan Jakarta pada malam hari di tahun 2019, REV AUTOMOTIVE lahir dari keresahan sulitnya mendapatkan komponen aerodinamika dan body kit lokal berkualitas presisi. Dari garasi kecil berukuran 4x6 meter dengan dua unit mesin las dan cetakan fiberglass, kami berkembang menjadi rumah modifikasi independen sekaligus komunitas otomotif yang memadukan kultur street racing Jepang dengan rekayasa modern.',
    'Menjadi barometer kultur modifikasi JDM dan produsen custom aero-kit terbaik di Asia Tenggara.',
    'Menghadirkan desain body kit orisinal berpresisi tinggi, membangun mobil berperforma ekstrem, serta mewadahi komunitas otomotif yang solid dan positif.',
    'Jl. Raya Otomotif No. 88, Blok JDM, Jakarta Selatan',
    '6281234567890',
    '@revautomotive.id'
);

INSERT INTO services (title, category, description, icon_code) VALUES 
('In-House Custom Body Kit', 'Aero & Exterior', 'Perancangan dan produksi widebody fender, front splitter, diffuser, serta GT-Wing berbahan FRP dan Dry Carbon Fiber dengan presisi 3D scanning.', 'fa-layer-group'),
('JDM Engine Swap & Tuning', 'Performance', 'Pembangunan ulang mesin (2JZ, RB26, SR20, K-Series), pemasangan turbocharger kit, custom exhaust titanium, hingga kalibrasi ECU standalone.', 'fa-gauge-high'),
('Stance, Fitment & Suspension', 'Handling', 'Setup coilover balap, air suspension management, custom camber arm, dan penyelarasan kaki-kaki untuk kebutuhan street maupun track day.', 'fa-dharmachakra'),
('Street Community & Midnight Run', 'Community', 'Penyelenggaraan agenda rutin kumpul komunitas, track day bersama, serta kolaborasi merchandise resmi REV AUTOMOTIVE.', 'fa-users');

INSERT INTO projects (project_name, car_model, category, year_built, specs, description, image_url) VALUES 
('SHIBUYA PHANTOM S15', 'Nissan Silvia S15 Spec-R', 'Full Build', 2024, 'Engine: SR20DET Stroker 2.2L Garrett G25-660 | Aero: REV Stage-3 Carbon Widebody | Wheels: Work Meister S1 3P', 'Proyek ikonik REV AUTOMOTIVE yang menggabungkan agresivitas widebody jalanan Tokyo dengan tenaga 520 HP siap sirkuit.', 's15_phantom.jpg'),
('MIDNIGHT APEX FD3S', 'Mazda RX-7 FD3S', 'Body Kit', 2025, 'Engine: 13B-REW Bridge Port | Aero: REV Custom Ducktail & Vent Hood | Suspension: Ohlins DFV', 'Pengembangan paket aerodinamika penuh berbahan serat karbon ringan untuk menjaga keseimbangan distribusi bobot 50:50.', 'rx7_apex.jpg'),
('TOUGE RUNNER EK9', 'Honda Civic Type R EK9', 'Engine & Tuning', 2023, 'Engine: K24A2 Frank Swap All-Motor | ECU: Haltech Elite 1500 | Exhaust: Custom Titanium Pie-Cut', 'Dibangun khusus untuk menaklukkan tikungan tajam dengan respons throttle instan dan bobot di bawah 980 kg.', 'ek9_touge.jpg');

INSERT INTO team_structure (full_name, role_title, division, bio, sort_order) VALUES 
('Nama Kamu (Founder)', 'Chief Executive Officer (CEO)', 'Executive Board', 'Pendiri REV AUTOMOTIVE, pengarah visi kreatif desain body kit, sekaligus pemimpin komunitas.', 1),
('Kenji Takahashi', 'Head of Aero & Bodywork', 'Design & Fabrication', 'Spesialis 3D CAD modeling dan fabrikasi cetakan serat karbon serta widebody.', 2),
('Raka Pratama', 'Lead Performance Tuner', 'Engine & Motorsport', 'Bertanggung jawab atas engine swap, kelistrikan standalone ECU, dan dyno tuning.', 3),
('Nadia Putri', 'Community & Brand Manager', 'Media & Events', 'Mengelola event midnight run, sponsor, dan lini apparel resmi REV AUTOMOTIVE.', 4);

-- Akun Admin Default -> Username: admin | Password: password123
INSERT INTO admins (username, password, full_name) VALUES (
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'CEO REV Automotive'
);
