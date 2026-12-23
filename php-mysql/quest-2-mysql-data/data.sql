use db_booking_lapangan;

-- data lapangan
insert into lapangan (nama_lapangan, lokasi, harga_per_jam) values
('Lapangan Futsal A', 'Jl. Soekarno Hatta No. 12, Malang', 120000),
('Lapangan Badminton B', 'Jl. Veteran No. 45, Malang', 60000),
('Lapangan Padel C', 'Jl. Ijen No. 8, Malang', 180000);

-- data users
insert into users (nama_lengkap, no_hp, email) values
('Aisyah Berlianti', '081234567801', 'aisyah@email.com'),
('Budi Santoso', '081234567802', 'budi@email.com'),
('Citra Lestari', '081234567803', 'citra@email.com'),
('Dimas Pratama', '081234567804', 'dimas@email.com'),
('Eka Putri', '081234567805', 'eka@email.com');

-- data bookings
insert into bookings (lapangan_id, user_id, tgl_booking, jam_mulai, durasi, total_harga, status_pembayaran) values
(1, 1, '2026-12-05', '18:00:00', 2, 240000, 'Lunas'),
(2, 2, '2026-12-07', '19:00:00', 2, 120000, 'Lunas'),
(3, 3, '2026-12-10', '16:00:00', 1, 180000, 'Pending'),
(1, 4, '2026-12-12', '20:00:00', 2, 240000, 'Lunas'),
(2, 1, '2026-12-15', '17:00:00', 3, 180000, 'Lunas'),
(1, 5, '2026-12-18', '19:00:00', 1, 120000, 'Pending'),
(3, 2, '2026-12-21', '15:00:00', 2, 360000, 'Lunas'),
(1, 3, '2027-01-04', '18:00:00', 2, 240000, 'Pending'),
(2, 4, '2027-01-08', '20:00:00', 2, 120000, 'Lunas'),
(1, 1, '2027-01-12', '19:00:00', 2, 240000, 'Lunas');

-- tampilkan semua booking dengan nama user dan lapangan
select bookings.id, users.nama_lengkap, lapangan.nama_lapangan, bookings.tgl_booking, bookings.jam_mulai, bookings.durasi, bookings.total_harga, bookings.status_pembayaran
from bookings
inner join users on bookings.user_id = users.id
inner join lapangan on bookings.lapangan_id = lapangan.id;

-- cari booking milik user tertentu
select bookings.id, users.nama_lengkap, lapangan.nama_lapangan, bookings.tgl_booking, bookings.status_pembayaran
from bookings
inner join users on bookings.user_id = users.id
inner join lapangan on bookings.lapangan_id = lapangan.id
where users.nama_lengkap like '%Aisyah%';

-- tampilkan booking bulan desember 2026 urut tanggal
select bookings.id, users.nama_lengkap, lapangan.nama_lapangan, bookings.tgl_booking, bookings.jam_mulai, bookings.total_harga
from bookings
inner join users on bookings.user_id = users.id
inner join lapangan on bookings.lapangan_id = lapangan.id
where month(bookings.tgl_booking) = 12 and year(bookings.tgl_booking) = 2026
order by bookings.tgl_booking asc;

-- hitung berapa kali tiap lapangan dibooking
select lapangan.nama_lapangan, count(bookings.id) as jumlah_booking
from lapangan
inner join bookings on lapangan.id = bookings.lapangan_id
group by lapangan.nama_lapangan;
