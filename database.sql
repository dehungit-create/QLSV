

create database if not exists student_manager  character set utf8mb4 collate utf8mb4_unicode_ci;
use student_manager;

create table if not exists users (
    id int AUTO_INCREMENT primary key,
    username varchar(50) not null unique,
    password varchar(255) not null,
    fullname varchar(100)
);


create table if not exists students(
    id int AUTO_INCREMENT primary key,
    st_id varchar(20) not null unique,
    st_name varchar(30) not null,
    st_class varchar(10) not null,
    st_gender varchar(10) not null,
    st_date date,
    st_address varchar(255)
);

create table if not exists subjects (
    id int AUTO_INCREMENT primary key,
    sj_id varchar(20) not null unique,
    sj_name varchar(255) not null,
    sj_credit int(10) not null
);

create table if not exists scores (
    id int AUTO_INCREMENT primary key,
    st_id varchar(20) not null,
    sj_id varchar(20) not null,
    score1 float,
    score2 float,
    score3 float,

    -- Liên kết bảng --
    foreign key (st_id) references students(st_id) on delete cascade on update cascade,
    foreign key (sj_id) references subjects(sj_id) on delete cascade on update cascade
);

ALTER TABLE students CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE users CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE subjects CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE scores CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

