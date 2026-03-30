CREATE DATABASE IF NOT EXISTS portfolio_vitania;
USE portfolio_vitania;

CREATE TABLE IF NOT EXISTS profile (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    subtitle VARCHAR(150),
    deskripsi TEXT,
    instagram_url VARCHAR(255),
    instagram_username VARCHAR(100),
    foto VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_skill VARCHAR(100) NOT NULL,
    persentase INT NOT NULL,
    warna VARCHAR(50) DEFAULT 'bg-primary'
);

CREATE TABLE IF NOT EXISTS kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    urutan INT DEFAULT 0
);

INSERT INTO profile (nama, subtitle, deskripsi, instagram_url, instagram_username, foto) VALUES (
    'Vitania Lusi',
    'Mahasiswa Sistem Informasi',
    'Hi! Aku Vitania Lusi, mahasiswa Sistem Informasi semester 4 di Fakultas Teknik, Universitas Mulawarman. Aku tertarik dengan bidang teknologi dan selalu bersemangat belajar hal-hal baru terkait sistem informasi. Selain itu, aku juga suka menjadi Master of Ceremony (MC) di berbagai acara.',
    'https://www.instagram.com/todayis_taniadella',
    '@todayis_taniadella',
    'assets/profil.jpeg'
);

INSERT INTO skills (nama_skill, persentase, warna) VALUES
    ('MC / Public Speaking', 95, 'bg-primary'),
    ('Kerja Sama Tim', 90, 'bg-success'),
    ('Manajemen Waktu', 85, 'bg-info');

INSERT INTO kegiatan (judul, deskripsi, gambar, urutan) VALUES
    ('Master Of Ceremony', 'Menjadi Master of Ceremony di acara Knowlage Center', 'assets/MCKC.jpeg', 1),
    ('Master Of Ceremony', 'Menjadi Master Of Ceremony di Acara Insevent 2025.', 'assets/MCInsevent.jpeg', 2),
    ('Panitia Inforsa System Competition', NULL, 'assets/PanitiaISC.jpeg', 3),
    ('Juara 2 Badminton ISC', NULL, 'assets/juara2ISC.jpeg', 4),
    ('Koordinator Acara 17 Agustus', NULL, 'assets/KordinatorAcara.jpeg', 5),
    ('Anggota Departemen Profesional Skill Development', NULL, 'assets/anggotaPSD.jpeg', 6);