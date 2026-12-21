CREATE DATABASE IF NOT EXISTS obidov_portal
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE obidov_portal;

CREATE TABLE IF NOT EXISTS biznes_yangiliklari (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sarlavha VARCHAR(200) NOT NULL,
  kategoriya VARCHAR(80) NOT NULL DEFAULT 'Biznes',
  muallif VARCHAR(120) NOT NULL DEFAULT 'Obidov Islombek',
  qisqa_matn VARCHAR(400) NOT NULL,
  matn MEDIUMTEXT NOT NULL,
  holat ENUM('qoralama', 'chop_etilgan') NOT NULL DEFAULT 'chop_etilgan',
  korishlar INT UNSIGNED NOT NULL DEFAULT 0,
  yaratilgan_vaqt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  yangilangan_vaqt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO biznes_yangiliklari (sarlavha, kategoriya, muallif, qisqa_matn, matn, holat) VALUES
  ('Kichik biznesda naqd oqimini boshqarish', 'Moliya', 'Obidov Islombek',
   'Haftalik tushum va xarajatlarni nazorat qilishning amaliy usullari.',
   'Biznes barqarorligi uchun faqat foyda emas, balki kassa uzluksizligi ham muhim.',
   'chop_etilgan'),
  ('Raqamli eksportda yangi imkoniyatlar', 'Bo‘zor', 'Aziz Karimov',
   'Masofaviy xizmatlar va IT mahsulotlarini tashqi bozorga chiqarish.',
   'Mahalliy jamoalar xalqaro platformalar orqali buyurtmalar hajmini oshirmoqda.',
   'chop_etilgan');