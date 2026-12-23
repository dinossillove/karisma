create database db_booking_lapangan;
use db_booking_lapangan;

-- tabel lapangan
create table lapangan (
    id int auto_increment primary key,
    nama_lapangan varchar(100) not null,
    lokasi varchar(150) not null,
    harga_per_jam decimal(10, 2) not null
);

-- tabel users
create table users (
    id int auto_increment primary key,
    nama_lengkap varchar(100) not null,
    no_hp varchar(20) not null,
    email varchar(100) not null unique
);

-- tabel bookings
create table bookings (
    id int auto_increment primary key,
    lapangan_id int not null,
    user_id int not null,
    tgl_booking date not null,
    jam_mulai time not null,
    durasi int not null,
    total_harga decimal(12, 2) not null,
    status_pembayaran varchar(20) not null default 'Pending',
    foreign key (lapangan_id) references lapangan(id),
    foreign key (user_id) references users(id)
);
