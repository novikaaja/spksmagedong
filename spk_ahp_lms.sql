CREATE DATABASE IF NOT EXISTS spk_sma_gedong;
USE spk_sma_gedong;

-- =====================================
-- TABEL USERS
-- =====================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

INSERT INTO users (username, password)
VALUES ('admin', 'admin12345');

-- =====================================
-- TABEL KRITERIA
-- =====================================

CREATE TABLE kriteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kriteria VARCHAR(100) NOT NULL
);

INSERT INTO kriteria (nama_kriteria)
VALUES
('Cost'),
('User'),
('Grading'),
('Feature');

-- =====================================
-- TABEL ALTERNATIF
-- =====================================

CREATE TABLE alternatif (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_alternatif VARCHAR(100) NOT NULL
);

INSERT INTO alternatif (nama_alternatif)
VALUES
('Moodle'),
('A-Tutor'),
('Dokeos');

-- =====================================
-- TABEL RESPONDEN
-- =====================================

CREATE TABLE responden (
    id INT AUTO_INCREMENT PRIMARY KEY,

    nama VARCHAR(100) NOT NULL,

    cost_user DOUBLE NOT NULL,
    cost_grading DOUBLE NOT NULL,
    cost_feature DOUBLE NOT NULL,

    user_grading DOUBLE NOT NULL,
    user_feature DOUBLE NOT NULL,

    grading_feature DOUBLE NOT NULL
);

INSERT INTO responden
(
    nama,
    cost_user,
    cost_grading,
    cost_feature,
    user_grading,
    user_feature,
    grading_feature
)
VALUES

('Noppiwca',0.3,0.2,0.14,0.3,0.2,0.3),
('Thithi',0.3,0.2,0.14,0.3,0.2,0.3),
('Mochi',0.3,0.2,0.14,0.3,0.2,0.25),
('Jin Zhao',0.5,0.25,0.17,0.5,0.25,0.3),
('Xie Zheng',0.3,0.2,0.14,0.3,0.2,0.3),
('Duan Jiaxu',0.3,0.25,0.17,0.5,0.25,0.3),
('Sang Yan',0.3,0.2,0.14,0.3,0.2,0.25),
('Zhang Lurang',0.3,0.25,0.17,0.5,0.25,0.3),
('He Yu',0.3,0.2,0.14,0.3,0.2,0.3),
('Zhang Linghe',0.3,0.25,0.17,0.5,0.25,0.3),
('Chen Zhe Yuan',0.3,0.2,0.14,0.3,0.2,0.25),
('Bai Jing Ting',0.5,0.25,0.17,0.5,0.25,0.3),
('Zhao Yiran',0.3,0.2,0.14,0.3,0.2,0.3),
('Lin Mur',0.5,0.25,0.17,0.5,0.25,0.3),
('Deng Kai',0.3,0.2,0.14,0.3,0.2,0.25),
('Song Weilong',0.5,0.25,0.17,0.5,0.25,0.3),
('Lin Yin',0.3,0.2,0.14,0.3,0.2,0.3),
('Arak',0.5,0.25,0.17,0.5,0.25,0.3),
('Zhao Zhao',0.3,0.2,0.14,0.3,0.2,0.25),
('Touqi',0.5,0.25,0.17,0.5,0.25,0.3),
('Cincau',0.3,0.2,0.14,0.3,0.2,0.3),
('Marquis Wuan',0.5,0.25,0.17,0.5,0.25,0.3),
('Yan Zheng',0.3,0.2,0.14,0.3,0.2,0.25),
('Xie Jiuheng',0.5,0.25,0.17,0.5,0.25,0.3),
('BLACKPINK',0.3,0.2,0.14,0.3,0.2,0.3),
('Jennie Kim',0.5,0.25,0.17,0.5,0.25,0.3),
('Park Chae Young',0.3,0.2,0.14,0.3,0.2,0.25),
('Lalisa Manoban',0.5,0.25,0.17,0.5,0.25,0.3),
('Kim Jisoo',0.3,0.2,0.14,0.3,0.2,0.3),
('BABYMONSTER',0.5,0.25,0.17,0.5,0.25,0.3);