-- Import into an empty MySQL/MariaDB database. No hard-coded database name.
SET NAMES utf8mb4;
CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(80) NOT NULL,
 email VARCHAR(254) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('member','admin') NOT NULL DEFAULT 'member'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE questions (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 category_id INT UNSIGNED NOT NULL,
 title VARCHAR(180) NOT NULL,
 body TEXT NOT NULL,
 image_path VARCHAR(255) NULL,
 accepted_answer_id INT UNSIGNED NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 KEY idx_questions_created (created_at,id),
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE answers (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 question_id INT UNSIGNED NOT NULL,
 user_id INT UNSIGNED NOT NULL,
 body TEXT NOT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE questions ADD CONSTRAINT fk_accepted
 FOREIGN KEY (accepted_answer_id) REFERENCES answers(id) ON DELETE SET NULL;
CREATE TABLE bookmarks (
 user_id INT UNSIGNED NOT NULL,
 question_id INT UNSIGNED NOT NULL,
 PRIMARY KEY (user_id,question_id),
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users(id,name,email,password_hash,role) VALUES
(1,'Deneme Üyesi','uye@example.test','$2y$12$uZ4LgGQNsPA74sJAVJzYceGKiYgUeTS0bFy.gJb57GhA3ewHLyGDK','member'),
(2,'Forum Yönetimi','yonetici@example.test','$2y$12$xXo8rGuLa1mNuPBlClOMNuWd/LLcdejI.CLsYpTNOdGlzp4NjsAoy','admin');
INSERT INTO categories(id,name) VALUES (1,'HTML ve CSS'),(2,'PHP'),(3,'Veritabanı');
INSERT INTO questions(id,user_id,category_id,title,body,image_path) VALUES
(1,1,3,'PDO prepared statement ne işe yarar?','SQL sorgularında kullanıcı verisini neden ayrı parametre olarak göndermeliyim?',NULL),
(2,1,1,'Menüyü dar ekranda nasıl düzenlerim?','Flexbox menüm dar ekranda sığmıyor. Ekte örnek yerleşim fikri var. Öğeleri hangi sırada göstermeliyim?','e2000000000000000000000000000001.png'),
(3,2,2,'PHP ile ortak menü nasıl kullanılır?','Aynı menüyü her sayfaya kopyalamadan başka bir dosyadan eklemek istiyorum.',NULL);
INSERT INTO answers(id,question_id,user_id,body) VALUES
(1,1,2,'Sorguyu prepare ile hazırla. Değerleri execute ile ayrı gönder; kullanıcı metni SQL sözdizimi olarak yorumlanmaz.'),
(2,1,1,'Arama da aynı kurala uyuyor. Aranan metin SQL metnine birleştirilmez, yer tutucuya bağlanır.'),
(3,3,1,'Menüyü bir dosyaya koy ve her sayfada include veya require ile çağır.');
UPDATE questions SET accepted_answer_id=3 WHERE id=3;
INSERT INTO bookmarks(user_id,question_id) VALUES(1,3);
