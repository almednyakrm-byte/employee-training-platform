CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE دورات (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE تقييمات (
  id INT AUTO_INCREMENT,
  دورة_id INT NOT NULL,
  rating INT NOT NULL,
  comment TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (دورة_id) REFERENCES دورات(id)
);

CREATE TABLE شهادات (
  id INT AUTO_INCREMENT,
  دورة_id INT NOT NULL,
  issued_date DATE NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (دورة_id) REFERENCES دورات(id)
);

CREATE TABLE موظفين (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE user_permissions (
  user_id INT NOT NULL,
  permission VARCHAR(255) NOT NULL,
  PRIMARY KEY (user_id, permission),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO دورات (title, description)
VALUES ('دورة أولى', 'وصف الدورة الأولى'),
       ('دورة ثانية', 'وصف الدورة الثانية');

INSERT INTO تقييمات (دورة_id, rating, comment)
VALUES (1, 5, 'ممتازة'),
       (2, 4, 'جيدة');

INSERT INTO شهادات (دورة_id, issued_date)
VALUES (1, '2022-01-01'),
       (2, '2022-01-15');

INSERT INTO موظفين (name, email, password, role)
VALUES ('موظف أول', 'موظف_أول@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'user');

INSERT INTO user_permissions (user_id, permission)
VALUES (1, 'قائمة الدورات'),
       (1, 'إضافة دورة'),
       (1, 'إدارة الدورات');

INSERT INTO user_permissions (user_id, permission)
VALUES (2, 'قائمة التقييمات'),
       (2, 'إضافة تقييم'),
       (2, 'إدارة التقييمات');

INSERT INTO user_permissions (user_id, permission)
VALUES (3, 'قائمة الشهادات'),
       (3, 'إضافة شهادة'),
       (3, 'إدارة الشهادات');