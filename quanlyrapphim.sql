-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 17, 2025 lúc 10:13 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quanlyrapphim`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ghe`
--

CREATE TABLE `ghe` (
  `MaGhe` int(11) NOT NULL,
  `MaPhong` int(11) NOT NULL,
  `Hang` varchar(5) DEFAULT NULL,
  `SoGhe` varchar(10) DEFAULT NULL,
  `TrangThai` enum('Trong','DaDat') DEFAULT 'Trong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `ghe`
--

INSERT INTO `ghe` (`MaGhe`, `MaPhong`, `Hang`, `SoGhe`, `TrangThai`) VALUES
(1, 1, 'A', 'A1', 'DaDat'),
(2, 1, 'A', 'A2', 'DaDat'),
(3, 1, 'A', 'A3', 'Trong'),
(4, 1, 'B', 'B1', 'Trong'),
(5, 1, 'B', 'B2', 'Trong'),
(6, 2, 'A', 'A1', 'Trong'),
(7, 2, 'A', 'A2', 'Trong'),
(8, 2, 'A', 'A3', 'Trong'),
(9, 2, 'B', 'B1', 'Trong'),
(10, 2, 'B', 'B2', 'Trong'),
(11, 3, 'A', 'A1', 'Trong'),
(12, 3, 'A', 'A2', 'Trong'),
(13, 3, 'A', 'A3', 'Trong'),
(14, 3, 'B', 'B1', 'Trong'),
(15, 3, 'B', 'B2', 'Trong'),
(16, 4, 'A', 'A1', 'Trong'),
(17, 4, 'A', 'A2', 'Trong'),
(18, 4, 'A', 'A3', 'Trong'),
(19, 4, 'B', 'B1', 'Trong'),
(20, 4, 'B', 'B2', 'Trong'),
(21, 5, 'A', 'A1', 'Trong'),
(22, 5, 'A', 'A2', 'Trong'),
(23, 5, 'A', 'A3', 'Trong'),
(24, 5, 'B', 'B1', 'Trong'),
(25, 5, 'B', 'B2', 'Trong'),
(26, 2, 'D', '4', 'DaDat');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khachhang`
--

CREATE TABLE `khachhang` (
  `MaKH` int(11) NOT NULL,
  `HoTen` varchar(100) DEFAULT NULL,
  `NamSinh` year(4) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `SoDienThoai` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `khachhang`
--

INSERT INTO `khachhang` (`MaKH`, `HoTen`, `NamSinh`, `Email`, `SoDienThoai`) VALUES
(1, 'Nguyễn Văn A', '2000', 'vana@gmail.com', '0901111111'),
(2, 'Trần Thị B', NULL, 'thib@gmail.com', '0902222222'),
(3, 'Lê Văn C', NULL, 'vanc@gmail.com', '0903333333'),
(4, 'Phạm Thị D', NULL, 'thid@gmail.com', '0904444444'),
(5, 'Hoàng Văn E', '2005', 'vane@gmail.com', '0905555555'),
(6, 'Trần Văn H', '1999', 'vanh@gmail.com', '0123456789'),
(8, 'Trần Văn J', '2000', 'vanj@gmail.com', '0123456789'),
(9, 'Hồ Thanh Tân', '2005', 'hothanhtan0906@gmail.com', '0357603687'),
(10, 'Nguyen Thi V', '1999', 'thiv@gmail.com', '0123456789'),
(14, 'Trần Hòai B', '1985', 'hoaib@gmail.com', '0901111112'),
(15, 'Trần Văn L', '1995', 'vanl@gmail.com', '0901111114'),
(16, 'Lý Văn A', '1989', 'lyvana@gmail.com', '0901111115');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lichchieu`
--

CREATE TABLE `lichchieu` (
  `MaLich` int(11) NOT NULL,
  `MaPhim` int(11) DEFAULT NULL,
  `MaPhong` int(11) DEFAULT NULL,
  `NgayChieu` date DEFAULT NULL,
  `GioChieu` time DEFAULT NULL,
  `GiaVe` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `lichchieu`
--

INSERT INTO `lichchieu` (`MaLich`, `MaPhim`, `MaPhong`, `NgayChieu`, `GioChieu`, `GiaVe`) VALUES
(1, 1, 1, '2025-09-25', '19:00:00', 80000.00),
(2, 2, 2, '2025-09-26', '20:00:00', 90000.00),
(3, 3, 3, '2025-09-27', '18:30:00', 100000.00),
(4, 9, 4, '2025-09-28', '21:00:00', 95000.00),
(6, 11, 5, '2025-10-30', '10:00:00', 150000.00),
(7, 9, 5, '2025-11-14', '10:30:00', 100000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `log_hoatdong`
--

CREATE TABLE `log_hoatdong` (
  `ID` int(11) NOT NULL,
  `TaiKhoan` varchar(100) NOT NULL,
  `HanhDong` varchar(255) NOT NULL,
  `ThoiGian` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `log_hoatdong`
--

INSERT INTO `log_hoatdong` (`ID`, `TaiKhoan`, `HanhDong`, `ThoiGian`) VALUES
(1, 'Hệ thống', 'Thêm khách hàng: Nguyễn Ngọc A', '2025-11-02 16:25:16'),
(2, 'Hệ thống', 'Sửa khách hàng: Hoàng Văn E', '2025-11-02 16:25:28'),
(3, 'Hệ thống', 'Thêm khách hàng: Trần Hòai B', '2025-11-02 16:30:24'),
(4, 'Hệ thống', 'Thêm khách hàng: Trần Văn L', '2025-11-02 16:34:30'),
(5, 'Hệ thống', 'Thêm khách hàng: Lý Văn A', '2025-11-02 16:38:39'),
(6, 'Hệ thống', 'Xóa khách hàng: Nguyễn Ngọc A', '2025-11-02 16:40:40');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phim`
--

CREATE TABLE `phim` (
  `MaPhim` int(11) NOT NULL,
  `TenPhim` varchar(100) NOT NULL,
  `TheLoai` varchar(50) DEFAULT NULL,
  `DaoDien` varchar(100) DEFAULT NULL,
  `NSX` varchar(255) NOT NULL,
  `ThoiLuong` int(11) DEFAULT NULL,
  `QuocGia` varchar(100) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `DienVien` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `phim`
--

INSERT INTO `phim` (`MaPhim`, `TenPhim`, `TheLoai`, `DaoDien`, `NSX`, `ThoiLuong`, `QuocGia`, `MoTa`, `HinhAnh`, `DienVien`) VALUES
(1, 'Avengers: Endgame', 'Hành động', 'Anthony Russo', 'Walt Disney Pictures', 180, 'Mỹ', 'Trận chiến cuối cùng với Thanos', '1761012270_3a720cf8bd1788c473a5.jpg', NULL),
(2, 'Titanic', 'Tình cảm', 'James Cameron', '', 195, 'Mỹ', 'Chuyện tình trên con tàu Titanic', '1761014740_1283974196cfa925a705.jpg', NULL),
(3, 'Spider-Man: No Way Home', 'Siêu anh hùng', 'Jon Watts', 'Đang cập nhật....', 148, 'Mỹ', 'Người Nhện đa vũ trụ', '1761014717_f2d53681c863b9edfd6e.jpg', NULL),
(7, 'Trò Chơi Ảo Giác: Ares ', 'Hành đông, Giả tưởng', 'Joachim Rønning  ', 'Walt Disney Pictures', 118, 'Mỹ', 'Trò Chơi Ảo Giác: Ares theo chân Ares - một thực thể ảo cực kỳ tinh vi được cử từ thế giới số đến thế giới thực trong một nhiệm vụ nguy hiểm, đánh dấu cuộc chạm trán đầu tiên giữa loài người và những thực thể trí tuệ nhân tạo.\r\n\r\n', '1761014726_db644bc385059d4ed858.jpg', NULL),
(8, 'Cục Vàng Của Ngoại  ', 'Gia đình', 'Khương Ngọc', '856 Pictures  ', 119, 'Việt Nam', 'Lấy cảm hứng từ những ký ức tuổi thơ ngọt ngào, “Cục Vàng Của Ngoại” mang đến câu chuyện ấm áp về tình bà cháu trong một xóm nhỏ chan chứa nghĩa tình. Bà Hậu – người phụ nữ cả đời tần tảo, nay trở thành chỗ dựa duy nhất của cháu ngoại khi con gái bỏ đi. Dẫu cuộc sống còn nhiều nhọc nhằn, tình thương bà dành cho cháu vẫn luôn trọn vẹn. Với bà, cháu là “cục vàng” – niềm vui, niềm an ủi và cũng là lẽ sống của đời mình. Bộ phim nhẹ nhàng dẫn khán giả trở lại những khoảnh khắc quen thuộc nơi xóm nhỏ: nụ cười hồn nhiên của cháu, vòng tay chở che của bà và sự đùm bọc từ hàng xóm láng giềng. Tất cả cùng hòa thành một bức tranh đời thường ấm áp, gợi nhắc về tuổi thơ bình yên và tình người mộc mạc, chân thành.', '1761102383_3eda812edf6157c957ef.jpg', 'Việt Hương, Hồng Đào, Hữu Châu, Lê Khánh, Băng Di, Lâm Thanh Mỹ'),
(9, 'Tee Yod: Quỷ Ăn Tạng 3  ', 'Kinh Dị', 'Narit Yuvaboon ', '', 104, 'Thái Lan', 'Yak và gia đình phải đối mặt với nỗi kinh hoàng mới khi “Yee” – cô em út – đột ngột mất tích bí ẩn. Yak buộc phải cùng Yos, Yod và Papan lên đường đến “Bong Sa Noh Bian” – khu rừng ma ám – để cứu Yee trước khi những linh hồn tà ác một lần nữa bị đánh thức.\r\n', '1761015654_82447ebe31848820fdb8.jpg', NULL),
(11, 'Nhà Bà Nữ', 'Hài', 'Trấn Thành', 'CJ HK Entertainment  ', 102, 'Việt Nam', 'Gia đình chữ “N” mỗi người một cá tính, một sở thích riêng nhưng tất cả đều phải chung tay vào công việc bận rộn của quán bánh canh cua nức tiếng của bà Nữ. Hình ảnh các thành viên gia đình bà Nữ đều rất gần gũi với hình mẫu người phụ nữ trong đời sống thường ngày: bản lĩnh, giỏi giang và thừa sức xoay trở với hằng hà sa số những thử thách trong cuộc sống. Nhà Bà Nữ tái hiện chân thực cuộc sống thường nhật của một gia đình lao động điển hình, sống bằng nghề bán bánh canh cua.\r\n\r\nNhà Bà Nữ do Kim Entertainment sản xuất, Trấn Thành đạo diễn. Bộ phim hội tụ những tên tuổi diễn viên thân quen với khán giả Việt như: Trấn Thành, Lê Giang, NSND Ngọc Giàu, Khả Như, Huỳnh Uyển Ân, Song Luân, Lê Dương Bảo Lâm, NSND Việt Anh, NSƯT Công Ninh, Ngân Quỳnh, Lý Hạo Mạnh Quỳnh, Phương Lan…\r\n\r\nNhà Bà Nữ dự kiến khởi chiếu 22.01.2023 (Mùng Một Tết Quý Mão). \r\n\r\n', '1761105572_8e509247a8e1b206ab25.jpg', 'Lê Giang, Trấn Thành, Song Luân, Khả Như, Lê Dương Bảo Lâm, NSND Ngọc Giàu, Uyển Ân');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phong`
--

CREATE TABLE `phong` (
  `MaPhong` int(11) NOT NULL,
  `TenPhong` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `SoGhe` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phongchieu`
--

CREATE TABLE `phongchieu` (
  `MaPhong` int(11) NOT NULL,
  `TenPhong` varchar(50) NOT NULL,
  `SoChoNgoi` int(11) NOT NULL,
  `TrangThai` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT 'Đang hoạt động',
  `HangGhe` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `phongchieu`
--

INSERT INTO `phongchieu` (`MaPhong`, `TenPhong`, `SoChoNgoi`, `TrangThai`, `HangGhe`) VALUES
(1, 'Phòng 1', 100, 'Đang hoạt động', NULL),
(2, 'Phòng 2', 25, 'Đang hoạt động', NULL),
(3, 'Phòng 3', 25, 'Bảo trì', NULL),
(4, 'Phòng 4', 25, 'Đóng cửa', NULL),
(5, 'Phòng VIP', 25, 'Đang hoạt động', NULL),
(7, 'Phòng SPVIP', 15, 'Đang Hoạt Động', 'A,B,C,D,E,'),
(9, 'Phòng SPVIP', 3, 'Đang Hoạt Động', 'A');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'admin', '', '$2y$10$u5EDZjzkkqHRKkFMZThNleKDQmQnntHK7cQ8KQpmbyz2o5CJ7mH8C', 'admin'),
(2, 'thanhtan', '', '$2y$10$AvIoHrQ.PqBYveN3WAfnl.a/sDODIIwX3mq9LGd5ZZ62SuRpWDoAm', 'user');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vexemphim`
--

CREATE TABLE `vexemphim` (
  `MaVe` int(11) NOT NULL,
  `MaPhong` int(11) NOT NULL,
  `HangGhe` char(1) NOT NULL,
  `SoGhe` varchar(10) DEFAULT NULL,
  `MaKH` int(11) NOT NULL,
  `GiaVe` decimal(10,2) NOT NULL,
  `NgayDat` date NOT NULL,
  `MaLich` int(11) DEFAULT NULL,
  `TinhTrang` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `vexemphim`
--

INSERT INTO `vexemphim` (`MaVe`, `MaPhong`, `HangGhe`, `SoGhe`, `MaKH`, `GiaVe`, `NgayDat`, `MaLich`, `TinhTrang`) VALUES
(1, 1, 'A', '10', 2, 100000.00, '2025-11-04', 1, 1),
(3, 2, 'A', '4', 10, 95000.00, '2025-11-10', 1, 0),
(4, 1, 'A', '1', 1, 95000.00, '2025-11-10', 1, 0),
(8, 5, 'A', '1', 1, 200000.00, '2025-11-11', NULL, 1),
(9, 5, 'B', '4', 8, 200000.00, '2025-11-11', NULL, 1),
(10, 2, '', NULL, 0, 100000.00, '0000-00-00', NULL, NULL),
(11, 1, 'A', '10', 1, 100000.00, '2025-11-11', NULL, 0),
(12, 2, 'A', '1', 2, 100000.00, '2025-11-11', NULL, 0);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `ghe`
--
ALTER TABLE `ghe`
  ADD PRIMARY KEY (`MaGhe`),
  ADD KEY `idx_MaPhong` (`MaPhong`);

--
-- Chỉ mục cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  ADD PRIMARY KEY (`MaKH`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Chỉ mục cho bảng `lichchieu`
--
ALTER TABLE `lichchieu`
  ADD PRIMARY KEY (`MaLich`),
  ADD KEY `idx_maPhim` (`MaPhim`),
  ADD KEY `idx_maPhong` (`MaPhong`);

--
-- Chỉ mục cho bảng `log_hoatdong`
--
ALTER TABLE `log_hoatdong`
  ADD PRIMARY KEY (`ID`);

--
-- Chỉ mục cho bảng `phim`
--
ALTER TABLE `phim`
  ADD PRIMARY KEY (`MaPhim`);

--
-- Chỉ mục cho bảng `phong`
--
ALTER TABLE `phong`
  ADD PRIMARY KEY (`MaPhong`);

--
-- Chỉ mục cho bảng `phongchieu`
--
ALTER TABLE `phongchieu`
  ADD PRIMARY KEY (`MaPhong`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `vexemphim`
--
ALTER TABLE `vexemphim`
  ADD PRIMARY KEY (`MaVe`),
  ADD UNIQUE KEY `unique_ghe_phong_lich` (`MaPhong`,`HangGhe`,`SoGhe`,`MaLich`),
  ADD KEY `MaLich` (`MaLich`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `ghe`
--
ALTER TABLE `ghe`
  MODIFY `MaGhe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `khachhang`
--
ALTER TABLE `khachhang`
  MODIFY `MaKH` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `lichchieu`
--
ALTER TABLE `lichchieu`
  MODIFY `MaLich` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `log_hoatdong`
--
ALTER TABLE `log_hoatdong`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `phim`
--
ALTER TABLE `phim`
  MODIFY `MaPhim` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `phong`
--
ALTER TABLE `phong`
  MODIFY `MaPhong` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `phongchieu`
--
ALTER TABLE `phongchieu`
  MODIFY `MaPhong` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `vexemphim`
--
ALTER TABLE `vexemphim`
  MODIFY `MaVe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `ghe`
--
ALTER TABLE `ghe`
  ADD CONSTRAINT `fk_ghe_phong` FOREIGN KEY (`MaPhong`) REFERENCES `phongchieu` (`MaPhong`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `lichchieu`
--
ALTER TABLE `lichchieu`
  ADD CONSTRAINT `fk_lich_phim` FOREIGN KEY (`MaPhim`) REFERENCES `phim` (`MaPhim`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lich_phong` FOREIGN KEY (`MaPhong`) REFERENCES `phongchieu` (`MaPhong`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `vexemphim`
--
ALTER TABLE `vexemphim`
  ADD CONSTRAINT `vexemphim_ibfk_1` FOREIGN KEY (`MaPhong`) REFERENCES `phongchieu` (`MaPhong`),
  ADD CONSTRAINT `vexemphim_ibfk_2` FOREIGN KEY (`MaLich`) REFERENCES `lichchieu` (`MaLich`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
