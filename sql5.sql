-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th2 20, 2025 lúc 04:33 AM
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
-- Cơ sở dữ liệu: `web_traicay`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `ImagePath` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`CategoryID`, `CategoryName`, `Description`, `ImagePath`) VALUES
(1, 'Trái cây miền Bắc', 'Đặc sản trái cây theo mùa của miền Bắc Việt Nam.', 'uploads/1740003876_traicay_mienbac.jpg'),
(2, 'Trái cây miền Nam ', 'Trái cây nhiệt đới thơm ngon, đặc sản miền Nam.', 'uploads/1740003744_traicay_miennam.jpg'),
(3, 'Trái cây nhập khẩu ', ' Trái cây tươi nhập khẩu chính ngạch từ nước ngoài.', 'uploads/1740003862_traicay_nhapkhau.jpg'),
(5, 'Trái cây theo mùa', ' Trái cây chỉ có vào từng thời điểm nhất định trong năm.', 'uploads/1740003957_traicay_theomua.jpg'),
(6, 'Trái cây sấy khô', ' Trái cây sấy giữ nguyên vị tự nhiên, tiện lợi khi dùng.', 'uploads/1740004056_traicay_saykho.jpg'),
(8, 'Trái cây làm quà tặng', 'Trái cây cao cấp, đóng gói sang trọng, thích hợp biếu tặng.', 'uploads/1740004155_traicay_quatang.jpg'),
(9, 'Trái cây cho bé ', ' Trái cây mềm, bổ dưỡng, an toàn cho trẻ nhỏ.', 'uploads/1740004224_traicay_chobe.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `inventory`
--

CREATE TABLE `inventory` (
  `InventoryID` int(11) NOT NULL,
  `ProductID` int(11) DEFAULT NULL,
  `QuantityReceived` int(11) NOT NULL,
  `ReceiveDate` datetime DEFAULT current_timestamp(),
  `StorageLocation` varchar(100) DEFAULT NULL,
  `Temperature` decimal(5,2) DEFAULT NULL,
  `Humidity` decimal(5,2) DEFAULT NULL,
  `BatchNumber` varchar(50) DEFAULT NULL,
  `QualityStatus` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lienhe`
--

CREATE TABLE `lienhe` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `lienhe`
--

INSERT INTO `lienhe` (`id`, `name`, `email`, `phone`, `subject`, `message`, `created_at`) VALUES
(1, 'phong', 'nchd3012@gmail.com', '0393570534', 'Khiếu nại', 'thái độ nhân viên rất tệ', '2025-02-03 16:59:07'),
(2, 'phong', 'nchd3012@gmail.com', '0393570534', 'Khiếu nại', 'thái độ nhân viên rất tệ', '2025-02-03 17:00:57'),
(3, 'phong', 'nchd3012@gmail.com', '0393570534', 'Khiếu nại', 'thái độ nhân viên rất tệ', '2025-02-03 17:03:56'),
(4, 'phong', 'nchd3012@gmail.com', '0393570534', 'khiếu nại', 'nhân viên  rất tệ', '2025-02-03 17:04:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `membershiplevels`
--

CREATE TABLE `membershiplevels` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(50) NOT NULL,
  `MinPoints` int(11) NOT NULL,
  `DiscountPercentage` decimal(5,2) DEFAULT NULL,
  `Benefits` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `membershiplevels`
--

INSERT INTO `membershiplevels` (`LevelID`, `LevelName`, `MinPoints`, `DiscountPercentage`, `Benefits`) VALUES
(1, 'Thành viên', 0, 0.00, 'Tích điểm sau mỗi lần mua hàng'),
(2, 'Thành viên Bạc', 500, 2.00, 'Giảm giá 2% cho tất cả đơn hàng'),
(3, 'Thành viên Vàng', 2000, 5.00, 'Giảm giá 5% cho tất cả đơn hàng, quà tặng sinh nhật');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orderdetails`
--

CREATE TABLE `orderdetails` (
  `OrderDetailID` int(11) NOT NULL,
  `OrderID` int(11) NOT NULL,
  `ProductID` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `UnitPrice` decimal(10,2) NOT NULL,
  `Subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orderdetails`
--

INSERT INTO `orderdetails` (`OrderDetailID`, `OrderID`, `ProductID`, `Quantity`, `UnitPrice`, `Subtotal`) VALUES
(20, 19, 11, 4, 12000.00, 48000.00),
(21, 19, 12, 1, 100000.00, 100000.00),
(22, 20, 11, 1, 12000.00, 12000.00),
(23, 21, 11, 1, 12000.00, 12000.00),
(24, 22, 11, 1, 12000.00, 12000.00),
(25, 23, 12, 1, 100000.00, 100000.00),
(26, 24, 12, 2, 100000.00, 200000.00),
(27, 25, 9, 1, 120000.00, 120000.00),
(28, 26, 11, 1, 12000.00, 12000.00),
(29, 27, 11, 2, 12000.00, 24000.00),
(30, 28, 11, 1, 12000.00, 12000.00),
(31, 29, 11, 1, 12000.00, 12000.00),
(32, 30, 11, 1, 12000.00, 12000.00),
(33, 31, 11, 2, 12000.00, 24000.00),
(34, 32, 11, 2, 12000.00, 24000.00),
(35, 33, 11, 1, 12000.00, 12000.00),
(36, 34, 11, 1, 12000.00, 12000.00),
(37, 35, 11, 1, 12000.00, 12000.00),
(38, 36, 11, 1, 12000.00, 12000.00),
(39, 37, 11, 1, 12000.00, 12000.00),
(40, 38, 11, 1, 12000.00, 12000.00),
(41, 39, 11, 1, 12000.00, 12000.00),
(42, 40, 11, 1, 12000.00, 12000.00),
(43, 41, 11, 1, 12000.00, 12000.00),
(44, 42, 11, 2, 12000.00, 24000.00),
(45, 43, 11, 1, 12000.00, 12000.00),
(46, 44, 11, 1, 12000.00, 12000.00),
(47, 45, 11, 1, 12000.00, 12000.00),
(48, 46, 11, 1, 12000.00, 12000.00),
(49, 47, 11, 1, 12000.00, 12000.00),
(50, 48, 12, 1, 100000.00, 100000.00),
(51, 49, 10, 1, 12000.00, 12000.00),
(52, 50, 10, 2, 12000.00, 24000.00),
(53, 51, 12, 1, 100000.00, 100000.00),
(54, 52, 10, 2, 12000.00, 24000.00),
(55, 53, 12, 1, 100000.00, 100000.00),
(56, 54, 11, 1, 12000.00, 12000.00),
(57, 55, 12, 1, 100000.00, 100000.00),
(58, 56, 11, 1, 12000.00, 12000.00),
(59, 57, 10, 1, 12000.00, 12000.00),
(60, 58, 11, 1, 12000.00, 12000.00),
(61, 59, 12, 2, 100000.00, 200000.00),
(62, 60, 10, 1, 12000.00, 12000.00),
(63, 61, 10, 2, 12000.00, 24000.00),
(64, 62, 11, 1, 12000.00, 12000.00),
(65, 63, 12, 1, 100000.00, 100000.00),
(66, 64, 9, 1, 120000.00, 120000.00),
(67, 65, 12, 1, 100000.00, 100000.00),
(68, 65, 11, 1, 12000.00, 12000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `OrderID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `OrderDate` datetime DEFAULT current_timestamp(),
  `TotalAmount` decimal(10,2) NOT NULL,
  `ShippingAddress` text NOT NULL,
  `PhoneNumber` varchar(15) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `PaymentMethod` varchar(50) NOT NULL,
  `OrderStatus` varchar(50) DEFAULT 'Chờ xác nhận',
  `DeliveryTime` datetime DEFAULT NULL,
  `StorageNotes` text DEFAULT NULL,
  `GiftWrapping` tinyint(1) DEFAULT 0,
  `GiftMessage` text DEFAULT NULL,
  `PreferredRipeness` varchar(50) DEFAULT NULL,
  `PaymentStatus` varchar(50) DEFAULT 'Pending',
  `MomoTransactionId` varchar(255) DEFAULT NULL,
  `VNPayTransactionId` varchar(255) DEFAULT NULL,
  `PaymentDate` datetime DEFAULT NULL,
  `ZaloPayTransId` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`OrderID`, `UserID`, `OrderDate`, `TotalAmount`, `ShippingAddress`, `PhoneNumber`, `Email`, `PaymentMethod`, `OrderStatus`, `DeliveryTime`, `StorageNotes`, `GiftWrapping`, `GiftMessage`, `PreferredRipeness`, `PaymentStatus`, `MomoTransactionId`, `VNPayTransactionId`, `PaymentDate`, `ZaloPayTransId`) VALUES
(10, 2, '2023-11-28 08:30:00', 120000.00, '456 Đường XYZ', '0909876543', 'customer1@example.com', 'COD', 'Đã hủy', '2023-11-29 10:00:00', 'Giữ mát', 0, NULL, 'Chín vừa', 'Pending', NULL, NULL, NULL, NULL),
(11, 3, '2023-11-29 14:00:00', 300000.00, '789 Đường QWE', '0908112233', 'customer2@example.com', 'Chuyển khoản', 'Chờ xác nhận', NULL, 'Giữ lạnh', 1, 'Chúc mừng sinh nhật!', 'Chín mềm', 'Pending', NULL, NULL, NULL, NULL),
(12, 2, '2023-12-03 09:00:00', 70000.00, '456 Đường XYZ', '0909876543', 'customer1@example.com', 'COD', 'Đã hủy', NULL, 'Giữ mát', 0, NULL, 'Chín vừa', 'Pending', NULL, NULL, NULL, NULL),
(13, 2, '2025-01-28 00:24:48', 63000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(14, 2, '2025-01-28 00:50:39', 90000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(15, 2, '2025-01-28 00:54:58', 63000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(16, 2, '2025-01-28 00:58:40', 13500.00, '123 NHS', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(17, 2, '2025-01-28 00:58:48', 0.00, '123 NHS', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(18, 2, '2025-01-28 00:58:58', 0.00, '123 NHS', '0393570534', 'admin@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(19, 1, '2025-02-01 00:50:52', 148000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(20, 1, '2025-02-07 04:27:07', 12000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(21, 2, '2025-02-07 05:38:11', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(22, 2, '2025-02-07 05:47:16', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(23, 2, '2025-02-07 05:54:36', 100000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(24, 2, '2025-02-07 05:58:32', 200000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(25, 2, '2025-02-07 06:01:24', 120000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(26, 2, '2025-02-07 06:04:38', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(27, 2, '2025-02-07 06:20:34', 24000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(28, 2, '2025-02-07 06:24:27', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(29, 2, '2025-02-07 06:27:18', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(30, 2, '2025-02-07 06:40:55', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(31, 2, '2025-02-07 06:48:01', 24000.00, '123aa', '0911382268', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(32, 2, '2025-02-07 06:53:51', 24000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(33, 2, '2025-02-08 03:25:15', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(34, 2, '2025-02-08 03:30:35', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(35, 2, '2025-02-08 03:33:06', 12000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(36, 2, '2025-02-08 03:41:14', 12000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(37, 2, '2025-02-08 03:44:52', 12000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(38, 2, '2025-02-08 03:49:02', 12000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Completed', NULL, '14805545', '2025-02-07 21:50:31', NULL),
(39, 2, '2025-02-08 04:08:21', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'zalopay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(40, 2, '2025-02-08 04:14:04', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'zalopay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(41, 2, '2025-02-08 04:30:10', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'zalopay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(42, 2, '2025-02-08 04:54:24', 24000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'zalopay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(43, 2, '2025-02-08 04:59:30', 12000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'zalopay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(44, 2, '2025-02-08 05:08:24', 12000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'zalopay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(45, 5, '2025-02-18 05:37:04', 10800.00, 'Trường THPT Nguyễn Hữu Cảnh, Nguyễn Hữu Cảnh, tt. Chợ Mới, Chợ Mới, An Giang', '0123456789', 'phong123@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(46, 1, '2025-02-19 04:21:12', 12000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(47, 1, '2025-02-19 04:22:37', 12000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(48, 1, '2025-02-19 04:23:06', 100000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'zalopay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(49, 1, '2025-02-19 04:24:06', 12000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(50, 1, '2025-02-19 04:25:09', 24000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(51, 1, '2025-02-19 05:25:06', 90000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(52, 6, '2025-02-19 05:35:48', 21600.00, 'Cổng Định An, Đại học Y dược Cần Thơ, 179 Nguyễn Văn Cừ, Phường An Khánh, Quận Ninh Kiều, Thành phố Cần Thơ', '0123456789', 'dhyd@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(53, 1, '2025-02-19 05:43:49', 100000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(54, 1, '2025-02-19 07:08:00', 10800.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(55, 1, '2025-02-19 07:10:34', 100000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(56, 1, '2025-02-19 07:11:35', 10800.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(57, 6, '2025-02-19 07:12:23', 12000.00, 'Cổng Định An, Đại học Y dược Cần Thơ, 179 Nguyễn Văn Cừ, Phường An Khánh, Quận Ninh Kiều, Thành phố Cần Thơ', '0123456789', 'dhyd@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(58, 6, '2025-02-19 07:22:45', 10800.00, 'Cổng Định An, Đại học Y dược Cần Thơ, 179 Nguyễn Văn Cừ, Phường An Khánh, Quận Ninh Kiều, Thành phố Cần Thơ', '0123456789', 'dhyd@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(59, 6, '2025-02-19 07:23:23', 180000.00, 'Cổng Định An, Đại học Y dược Cần Thơ, 179 Nguyễn Văn Cừ, Phường An Khánh, Quận Ninh Kiều, Thành phố Cần Thơ', '0123456789', 'dhyd@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(60, 6, '2025-02-19 07:40:50', 10800.00, 'Cổng Định An, Đại học Y dược Cần Thơ, 179 Nguyễn Văn Cừ, Phường An Khánh, Quận Ninh Kiều, Thành phố Cần Thơ', '0123456789', 'dhyd@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(61, 6, '2025-02-19 07:52:00', 21360.00, 'Cổng Định An, Đại học Y dược Cần Thơ, 179 Nguyễn Văn Cừ, Phường An Khánh, Quận Ninh Kiều, Thành phố Cần Thơ', '0123456789', 'dhyd@gmail.com', 'cod', 'Đã giao hàng', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(62, 1, '2025-02-19 08:12:51', 10680.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(63, 1, '2025-02-19 08:18:57', 89000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(64, 1, '2025-02-19 08:25:15', 106800.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Đã giao hàng', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL),
(65, 7, '2025-02-19 08:34:22', 112000.00, 'Cầu Cần Thơ, Phường Hưng Phú, Quận Cái Răng, Thành phố Cần Thơ', '0123456789', 'huynhtran123b@gmail.com', 'cod', 'Đã giao hàng', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `paymentmethods`
--

CREATE TABLE `paymentmethods` (
  `PaymentMethodID` int(11) NOT NULL,
  `MethodName` varchar(50) NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `StockQuantity` int(11) NOT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `SupplierID` int(11) DEFAULT NULL,
  `Origin` varchar(100) DEFAULT NULL,
  `HarvestDate` date DEFAULT NULL,
  `ExpiryDate` date DEFAULT NULL,
  `StorageConditions` text DEFAULT NULL,
  `Unit` varchar(20) DEFAULT NULL,
  `Nutrition` text DEFAULT NULL,
  `Certification` varchar(100) DEFAULT NULL,
  `Seasonality` varchar(50) DEFAULT NULL,
  `ImagePath` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`ProductID`, `ProductName`, `Description`, `Price`, `StockQuantity`, `CategoryID`, `SupplierID`, `Origin`, `HarvestDate`, `ExpiryDate`, `StorageConditions`, `Unit`, `Nutrition`, `Certification`, `Seasonality`, `ImagePath`) VALUES
(9, 'Sầu riêng Ri6 ', 'Cơm dày, béo ngậy, mùi thơm đặc trưng.', 250000.00, 998, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/saurieng.jpg'),
(10, 'Bưởi da xanh ', 'Vỏ mỏng, múi to, vị ngọt thanh', 90000.00, 1191, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/nho.jpg'),
(11, 'Táo Envy (New Zealand)', ' Giòn, ngọt, giàu dinh dưỡng.', 180000.00, 962, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/táo đỏ.jpg'),
(12, 'Nho đen không hạt (Úc) ', 'Ngọt đậm, vỏ mỏng, giàu vitamin.', 250000.00, 1988, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/buoi.jpg'),
(13, 'Vải thiều ', 'Ngọt, mọng nước, đặc sản Bắc Giang.', 80000.00, 1000, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/vai_thieu.jpg'),
(14, 'Xoài cát Hòa Lộc', ' Thơm, ngọt đậm, ruột vàng hấp dẫn.', 120000.00, 1000, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(15, 'Mận hậu', ' Chua ngọt, giòn, nổi tiếng ở Sơn La', 90000.00, 1000, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(16, 'Táo mèo ', 'Vị chua chát, dùng ngâm rượu hoặc làm siro.', 60000.00, 1000, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(18, 'Cherry (Mỹ) ', ' Mọng nước, vị ngọt, giàu chất chống oxy hóa. ', 450000.00, 1000, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(19, 'Dâu tây Đà Lạt ', 'Chua ngọt, thơm ngon, giàu vitamin C. ', 150000.00, 1000, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(20, 'Bơ 034 ', 'Thịt dẻo, béo ngậy, phù hợp làm sinh tố.', 10000.00, 2000, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(21, 'Thanh long ruột đỏ', ' Ngọt mát, giàu chất xơ, đẹp mắt. ', 70000.00, 1000, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(22, 'Mít sấy ', 'Giòn rụm, giữ nguyên hương vị mít chín. ', 200000.00, 1000, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(23, 'Xoài sấy dẻo ', ' Dai, ngọt thanh, giàu dinh dưỡng. ', 180000.00, 1000, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(24, 'Chuối sấy', ' Giòn xốp, thơm, tốt cho tiêu hóa. ', 100000.00, 1000, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(25, 'Nho mẫu đơn (Nhật Bản)', ' Trái to, ngọt lịm, sang trọng. ', 1200000.00, 1000, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(26, 'Dưa lưới ', ' Ngọt thanh, nhiều nước, đẹp mắt.', 150000.00, 1000, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(27, 'Chuối lùn ', ' Dẻo, ngọt tự nhiên, dễ ăn. ', 50000.00, 1000, 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/chuoilun.jpg'),
(28, 'Lê Hàn Quốc', ' Mọng nước, vị thanh mát, dễ tiêu hóa.', 180000.00, 1000, 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `promotions`
--

CREATE TABLE `promotions` (
  `PromotionID` int(11) NOT NULL,
  `PromotionName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `StartDate` datetime NOT NULL,
  `EndDate` datetime NOT NULL,
  `DiscountType` enum('Percentage','FixedAmount') NOT NULL,
  `DiscountValue` decimal(10,2) NOT NULL,
  `MinimumOrderValue` decimal(10,2) DEFAULT NULL,
  `MaximumDiscount` decimal(10,2) DEFAULT NULL,
  `Status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `promotions`
--

INSERT INTO `promotions` (`PromotionID`, `PromotionName`, `Description`, `StartDate`, `EndDate`, `DiscountType`, `DiscountValue`, `MinimumOrderValue`, `MaximumDiscount`, `Status`) VALUES
(1, 'Giảm giá cuối năm', 'Giảm giá 10% cho tất cả đơn hàng', '2023-12-20 00:00:00', '2023-12-31 23:59:59', 'Percentage', 10.00, 200000.00, 50000.00, 'Active'),
(2, 'Miễn phí vận chuyển', 'Miễn phí vận chuyển cho đơn hàng từ 500k', '2023-12-01 00:00:00', '2023-12-15 23:59:59', 'FixedAmount', 30000.00, 500000.00, 30000.00, 'Active'),
(3, 'Tặng voucher 50k', 'Tặng voucher 50k cho đơn hàng từ 300k', '2023-12-15 00:00:00', '2023-12-31 23:59:59', 'FixedAmount', 50000.00, 300000.00, 50000.00, 'Active');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `qualitycontrol`
--

CREATE TABLE `qualitycontrol` (
  `CheckID` int(11) NOT NULL,
  `ProductID` int(11) NOT NULL,
  `BatchNumber` varchar(50) NOT NULL,
  `CheckDate` datetime DEFAULT current_timestamp(),
  `Temperature` decimal(5,2) DEFAULT NULL,
  `Humidity` decimal(5,2) DEFAULT NULL,
  `Appearance` varchar(100) DEFAULT NULL,
  `Ripeness` varchar(50) DEFAULT NULL,
  `Notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `ReviewID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `ProductID` int(11) DEFAULT NULL,
  `OrderID` int(11) DEFAULT NULL,
  `Rating` int(11) NOT NULL,
  `Comment` text DEFAULT NULL,
  `ReviewDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `shippingmethods`
--

CREATE TABLE `shippingmethods` (
  `ShippingMethodID` int(11) NOT NULL,
  `MethodName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `BaseCost` decimal(10,2) NOT NULL,
  `TemperatureControlled` tinyint(1) DEFAULT 0,
  `EstimatedDeliveryTime` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `shippingmethods`
--

INSERT INTO `shippingmethods` (`ShippingMethodID`, `MethodName`, `Description`, `BaseCost`, `TemperatureControlled`, `EstimatedDeliveryTime`) VALUES
(1, 'Giao hàng tiêu chuẩn', 'Giao hàng trong 3-5 ngày', 30000.00, 0, '3-5 ngày'),
(2, 'Giao hàng nhanh', 'Giao hàng trong 24h', 50000.00, 0, '24 giờ'),
(3, 'Giao hàng lạnh', 'Giao hàng trong 24h, bảo quản lạnh', 80000.00, 1, '24 giờ');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `subscriptions`
--

CREATE TABLE `subscriptions` (
  `SubscriptionID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `PlanType` varchar(50) NOT NULL,
  `Frequency` varchar(50) NOT NULL,
  `StartDate` date NOT NULL,
  `NextDeliveryDate` date DEFAULT NULL,
  `Status` varchar(50) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `subscriptions`
--

INSERT INTO `subscriptions` (`SubscriptionID`, `UserID`, `PlanType`, `Frequency`, `StartDate`, `NextDeliveryDate`, `Status`) VALUES
(1, 2, 'Hàng tuần', 'Thứ 2 hàng tuần', '2023-12-04', '2023-12-11', 'Active'),
(2, 3, 'Hàng tháng', 'Ngày 1 hàng tháng', '2023-12-01', '2024-01-01', 'Active'),
(3, 2, 'Hàng tuần', 'Thứ 6 hàng tuần', '2023-12-08', '2023-12-15', 'Active');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `suppliers`
--

CREATE TABLE `suppliers` (
  `SupplierID` int(11) NOT NULL,
  `SupplierName` varchar(100) NOT NULL,
  `Address` text DEFAULT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `ContractDetails` text DEFAULT NULL,
  `CertificationDetails` text DEFAULT NULL,
  `Status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `suppliers`
--

INSERT INTO `suppliers` (`SupplierID`, `SupplierName`, `Address`, `Phone`, `Email`, `ContractDetails`, `CertificationDetails`, `Status`) VALUES
(1, 'Nông trại Hòa Lộc', 'Cái Bè, Tiền Giang', '0909123456', 'hoaloc@example.com', 'Hợp đồng cung cấp xoài', 'VietGAP', 'Active'),
(2, 'Vườn trái cây Vĩnh Kim', 'Châu Thành, Tiền Giang', '0909654321', 'vinhkim@example.com', 'Hợp đồng cung cấp vú sữa', 'GlobalGAP', 'Active'),
(3, 'Công ty TNHH Nông sản Đà Lạt', 'Đà Lạt, Lâm Đồng', '0908112233', 'dalatfarm@example.com', 'Hợp đồng cung cấp dâu tây', 'Organic certified', 'Active');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tintuc`
--

CREATE TABLE `tintuc` (
  `id_tintuc` int(11) NOT NULL,
  `tieude` varchar(255) NOT NULL,
  `noidung` text NOT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `ngay_dang` datetime DEFAULT current_timestamp(),
  `CategoryID` int(11) DEFAULT NULL,
  `tin_noi_bat` tinyint(1) DEFAULT 0,
  `luot_xem` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tintuc`
--

INSERT INTO `tintuc` (`id_tintuc`, `tieude`, `noidung`, `hinh_anh`, `ngay_dang`, `CategoryID`, `tin_noi_bat`, `luot_xem`) VALUES
(6, '## Sầu Riêng: Thiên Đường Mùi Hương Hay Địa Ngục Khứu Giác?', '<p>Sầu ri&ecirc;ng, với vẻ ngo&agrave;i x&ugrave; x&igrave;, gai g&oacute;c như một ph&aacute;o đ&agrave;i, từ l&acirc;u đ&atilde; l&agrave; một loại tr&aacute;i c&acirc;y g&acirc;y tranh c&atilde;i bậc nhất tr&ecirc;n thế giới. Người ta y&ecirc;u n&oacute; đến cuồng si, sẵn s&agrave;ng vượt h&agrave;ng ng&agrave;n c&acirc;y số chỉ để thưởng thức một miếng. Nhưng cũng c&oacute; những người chỉ cần ngửi thấy m&ugrave;i hương thoang thoảng của n&oacute; l&agrave; đ&atilde; vội bịt mũi, chạy trốn. Vậy, sầu ri&ecirc;ng thực sự l&agrave; thi&ecirc;n đường m&ugrave;i hương hay địa ngục khứu gi&aacute;c? Nh&igrave;n v&agrave;o bức ảnh, ta thấy những quả sầu ri&ecirc;ng đ&atilde; được bổ đ&ocirc;i, khoe ra những m&uacute;i v&agrave;ng &oacute;ng, căng mọng, như những thỏi v&agrave;ng r&ograve;ng ẩn m&igrave;nh trong lớp vỏ gai g&oacute;c. M&agrave;u v&agrave;ng đậm, b&eacute;o ngậy của m&uacute;i sầu ri&ecirc;ng dường như đ&atilde; k&iacute;ch th&iacute;ch mọi gi&aacute;c quan, mời gọi người thưởng thức kh&aacute;m ph&aacute;. Lớp vỏ d&agrave;y, chi ch&iacute;t gai nhọn bảo vệ những m&uacute;i sầu ri&ecirc;ng qu&yacute; gi&aacute; b&ecirc;n trong. Một quả sầu ri&ecirc;ng nguy&ecirc;n vẹn nằm ph&iacute;a sau, như một lời nhắc nhở về sự ki&ecirc;n nhẫn cần thiết để c&oacute; thể thưởng thức m&oacute;n qu&agrave; đặc biệt n&agrave;y. Sầu ri&ecirc;ng, hay c&ograve;n gọi l&agrave; &quot;vua của c&aacute;c loại tr&aacute;i c&acirc;y,&quot; c&oacute; nguồn gốc từ khu vực Đ&ocirc;ng Nam &Aacute;, đặc biệt l&agrave; Malaysia, Indonesia v&agrave; Th&aacute;i Lan. Hương vị của sầu ri&ecirc;ng v&ocirc; c&ugrave;ng phức tạp, kh&ocirc;ng thể so s&aacute;nh với bất kỳ loại tr&aacute;i c&acirc;y n&agrave;o kh&aacute;c. Người ta mi&ecirc;u tả n&oacute; như sự kết hợp của hạnh nh&acirc;n, ph&ocirc; mai, tỏi, h&agrave;nh t&acirc;y, mật ong v&agrave; kem. Một số người c&ograve;n cảm nhận được hương vị của caramel ch&aacute;y, rượu rum hay thậm ch&iacute; l&agrave; nấm truffle. Điều khiến sầu ri&ecirc;ng trở n&ecirc;n đặc biệt (v&agrave; g&acirc;y tranh c&atilde;i) ch&iacute;nh l&agrave; m&ugrave;i hương nồng n&agrave;n, mạnh mẽ của n&oacute;. M&ugrave;i hương n&agrave;y lan tỏa rất xa, c&oacute; thể ngửi thấy từ c&aacute;ch đ&oacute; h&agrave;ng m&eacute;t. Ch&iacute;nh v&igrave; vậy, sầu ri&ecirc;ng thường bị cấm mang l&ecirc;n c&aacute;c phương tiện c&ocirc;ng cộng, kh&aacute;ch sạn hay thậm ch&iacute; l&agrave; một số t&ograve;a nh&agrave; c&ocirc;ng cộng ở nhiều quốc gia. Vậy, tại sao m&ugrave;i hương của sầu ri&ecirc;ng lại g&acirc;y ra những phản ứng tr&aacute;i chiều đến vậy? C&aacute;c nh&agrave; khoa học đ&atilde; x&aacute;c định được hơn 400 hợp chất tạo n&ecirc;n m&ugrave;i hương phức tạp của sầu ri&ecirc;ng. Trong số đ&oacute;, c&oacute; những hợp chất tạo ra m&ugrave;i thơm ngọt ng&agrave;o, dễ chịu, nhưng cũng c&oacute; những hợp chất tạo ra m&ugrave;i hăng, kh&oacute; chịu. Sự kết hợp của những hợp chất n&agrave;y, c&ugrave;ng với nồng độ kh&aacute;c nhau của ch&uacute;ng, tạo n&ecirc;n m&ugrave;i hương đặc trưng của từng loại sầu ri&ecirc;ng. Đối với những người y&ecirc;u th&iacute;ch sầu ri&ecirc;ng, m&ugrave;i hương của n&oacute; l&agrave; một sự quyến rũ kh&oacute; cưỡng. Họ mi&ecirc;u tả n&oacute; như một bản giao hưởng của c&aacute;c m&ugrave;i hương, một sự kết hợp ho&agrave;n hảo giữa ngọt ng&agrave;o, b&eacute;o ngậy v&agrave; một ch&uacute;t hăng cay. Họ sẵn s&agrave;ng bỏ qua những lời ch&ecirc; bai, thậm ch&iacute; c&ograve;n tự h&agrave;o về t&igrave;nh y&ecirc;u đặc biệt của m&igrave;nh d&agrave;nh cho loại tr&aacute;i c&acirc;y n&agrave;y. Tuy nhi&ecirc;n, đối với những người kh&ocirc;ng quen với m&ugrave;i hương của sầu ri&ecirc;ng, n&oacute; c&oacute; thể g&acirc;y ra cảm gi&aacute;c kh&oacute; chịu, thậm ch&iacute; l&agrave; buồn n&ocirc;n. Họ cảm thấy m&ugrave;i hương qu&aacute; nồng nặc, qu&aacute; hăng, qu&aacute; kh&oacute; chịu để c&oacute; thể chấp nhận. Thậm ch&iacute;, c&oacute; những người c&ograve;n cảm thấy m&ugrave;i hương của sầu ri&ecirc;ng giống như m&ugrave;i tất thối, m&ugrave;i ga r&ograve; rỉ hay m&ugrave;i r&aacute;c thải. Sự kh&aacute;c biệt trong phản ứng của mỗi người đối với m&ugrave;i hương của sầu ri&ecirc;ng c&oacute; thể li&ecirc;n quan đến yếu tố di truyền, văn h&oacute;a v&agrave; trải nghiệm c&aacute; nh&acirc;n. Một số nghi&ecirc;n cứu cho thấy rằng những người c&oacute; gen nhất định c&oacute; khả năng cảm nhận m&ugrave;i hương của sầu ri&ecirc;ng mạnh mẽ hơn những người kh&aacute;c. Ngo&agrave;i ra, những người lớn l&ecirc;n trong m&ocirc;i trường quen thuộc với sầu ri&ecirc;ng thường dễ d&agrave;ng chấp nhận m&ugrave;i hương của n&oacute; hơn những người chưa từng tiếp x&uacute;c với loại tr&aacute;i c&acirc;y n&agrave;y. T&oacute;m lại, sầu ri&ecirc;ng l&agrave; một loại tr&aacute;i c&acirc;y độc đ&aacute;o v&agrave; g&acirc;y tranh c&atilde;i. M&ugrave;i hương của n&oacute; c&oacute; thể l&agrave; thi&ecirc;n đường đối với một số người, nhưng lại l&agrave; địa ngục đối với những người kh&aacute;c. D&ugrave; bạn y&ecirc;u hay gh&eacute;t sầu ri&ecirc;ng, kh&ocirc;ng thể phủ nhận rằng n&oacute; l&agrave; một biểu tượng văn h&oacute;a đặc biệt của Đ&ocirc;ng Nam &Aacute;, một m&oacute;n qu&agrave; thi&ecirc;n nhi&ecirc;n m&agrave; bạn n&ecirc;n thử &iacute;t nhất một lần trong đời (nếu bạn đủ can đảm!). H&atilde;y nhớ rằng, sự đ&aacute;nh gi&aacute; về m&ugrave;i hương l&agrave; ho&agrave;n to&agrave;n chủ quan, v&agrave; kh&ocirc;ng ai c&oacute; thể ph&aacute;n x&eacute;t sở th&iacute;ch của bạn. H&atilde;y thử một miếng sầu ri&ecirc;ng v&agrave; tự m&igrave;nh đưa ra kết luận: liệu n&oacute; l&agrave; thi&ecirc;n đường hay địa ngục?</p>\r\n', 'https://media.cooky.vn/images/blog-2016/9-loai-trai-cay-mua-he-dac-san-viet-nam-nhat-dinh-phai-thuong-thuc-ngay-keo-lo%203.jpg', '2025-02-16 07:03:54', 1, 1, 3),
(8, 'Tuyệt vời! Dưới đây là một bài báo chi tiết về tác dụng của táo đỏ, dựa trên hình ảnh và yêu cầu của bạn:', '\n**Tiêu đề:** Táo Đỏ: \"Viên Ngọc\" Dinh Dưỡng Cho Sức Khỏe Vàng\n\n**Mở đầu:**\n\nTrong bức ảnh mà chúng ta thấy, những quả táo đỏ căng mọng, bóng bẩy, nằm gọn trong chiếc bát trắng tinh khôi, trên nền vải thổ cẩm ấm áp. Vẻ ngoài hấp dẫn này không chỉ là một lời mời gọi thị giác, mà còn là một lời hứa về những lợi ích sức khỏe tuyệt vời mà loại quả này mang lại. Táo đỏ, hay còn gọi là đại táo, từ lâu đã được biết đến như một \"siêu thực phẩm\" trong y học cổ truyền, và ngày nay, khoa học hiện đại cũng đã chứng minh những giá trị dinh dưỡng vượt trội của nó.\n\n**Táo Đỏ: Kho Báu Dinh Dưỡng Thu Nhỏ**\n\nTáo đỏ không chỉ là một món ăn ngon miệng mà còn là một nguồn cung cấp dồi dào các chất dinh dưỡng thiết yếu cho cơ thể. Chúng chứa:\n\n*   **Vitamin:** Đặc biệt là vitamin C, một chất chống oxy hóa mạnh mẽ, giúp tăng cường hệ miễn dịch và bảo vệ tế bào khỏi tổn thương. Ngoài ra, táo đỏ còn chứa vitamin A, vitamin B, và vitamin K.\n*   **Khoáng chất:** Táo đỏ giàu kali, một khoáng chất quan trọng giúp điều hòa huyết áp và chức năng tim mạch. Chúng cũng cung cấp canxi, sắt, magie, và phốt pho.\n*   **Chất xơ:** Chất xơ trong táo đỏ giúp cải thiện hệ tiêu hóa, ngăn ngừa táo bón, và duy trì cảm giác no lâu, hỗ trợ kiểm soát cân nặng.\n*   **Chất chống oxy hóa:** Táo đỏ chứa nhiều hợp chất chống oxy hóa như flavonoid và polyphenol, giúp bảo vệ cơ thể khỏi các gốc tự do gây hại, giảm nguy cơ mắc các bệnh mãn tính như tim mạch, ung thư, và tiểu đường.\n\n**Những Lợi Ích Sức Khỏe Vàng Của Táo Đỏ**\n\nVới thành phần dinh dưỡng phong phú, táo đỏ mang lại nhiều lợi ích sức khỏe đáng kể:\n\n1.  **Tăng cường hệ miễn dịch:** Hàm lượng vitamin C cao trong táo đỏ giúp kích thích sản xuất tế bào bạch cầu, tăng cường khả năng chống lại nhiễm trùng và bệnh tật.\n2.  **Cải thiện sức khỏe tim mạch:** Kali trong táo đỏ giúp điều hòa huyết áp, trong khi chất xơ và chất chống oxy hóa giúp giảm cholesterol xấu (LDL) và ngăn ngừa xơ vữa động mạch.\n3.  **Hỗ trợ tiêu hóa:** Chất xơ trong táo đỏ giúp cải thiện nhu động ruột, ngăn ngừa táo bón và các vấn đề tiêu hóa khác.\n4.  **Giảm căng thẳng, cải thiện giấc ngủ:** Táo đỏ có tác dụng an thần nhẹ, giúp giảm căng thẳng, lo âu, và cải thiện chất lượng giấc ngủ. Một tách trà táo đỏ ấm trước khi đi ngủ có thể giúp bạn thư giãn và dễ dàng đi vào giấc ngủ hơn.\n5.  **Làm đẹp da:** Vitamin C và các chất chống oxy hóa trong táo đỏ giúp bảo vệ da khỏi tác hại của ánh nắng mặt trời và các gốc tự do, làm chậm quá trình lão hóa, giúp da sáng mịn và khỏe mạnh hơn.\n6.  **Bổ máu:** Táo đỏ chứa sắt, một khoáng chất quan trọng cho quá trình sản xuất hồng cầu, giúp ngăn ngừa thiếu máu và tăng cường năng lượng cho cơ thể.\n7.  **Hỗ trợ sức khỏe xương:** Canxi và các khoáng chất khác trong táo đỏ giúp duy trì xương chắc khỏe, ngăn ngừa loãng xương.\n\n**Cách Sử Dụng Táo Đỏ Hiệu Quả**\n\nTáo đỏ có thể được sử dụng theo nhiều cách khác nhau:\n\n*   **Ăn trực tiếp:** Táo đỏ tươi hoặc khô đều có thể ăn trực tiếp như một món ăn vặt bổ dưỡng.\n*   **Nấu chè, hầm canh:** Táo đỏ thường được sử dụng trong các món chè, canh hầm, hoặc các món ăn bổ dưỡng khác.\n*   **Ngâm rượu:** Rượu táo đỏ được cho là có tác dụng bổ máu, tăng cường sức khỏe.\n*   **Pha trà:** Trà táo đỏ là một thức uống thơm ngon, bổ dưỡng, có tác dụng an thần, giảm căng thẳng.\n\n**Lưu Ý Khi Sử Dụng:**\n\nMặc dù táo đỏ rất tốt cho sức khỏe, nhưng bạn cũng cần lưu ý một số điều sau:\n\n*   Không nên ăn quá nhiều táo đỏ cùng một lúc, đặc biệt là đối với những người có vấn đề về tiêu hóa.\n*   Những người bị tiểu đường nên tham khảo ý kiến bác sĩ trước khi sử dụng táo đỏ, vì chúng có chứa đường.\n*   Chọn mua táo đỏ có nguồn gốc rõ ràng, đảm bảo chất lượng và an toàn vệ sinh thực phẩm.\n\n**Kết luận:**\n\nTáo đỏ là một loại quả tuyệt vời, mang lại nhiều lợi ích sức khỏe đáng kể. Hãy bổ sung táo đỏ vào chế độ ăn uống hàng ngày của bạn để tận hưởng những giá trị dinh dưỡng mà nó mang lại. Từ việc tăng cường hệ miễn dịch đến cải thiện sức khỏe tim mạch và làm đẹp da, táo đỏ xứng đáng là một \"viên ngọc\" dinh dưỡng quý giá cho sức khỏe vàng của bạn.\n', 'uploads/articles/67b2380a64e02.jpg', '2025-02-17 02:10:02', 1, 1, 1),
(9, 'Tuyệt vời! Dưới đây là một bài báo chi tiết về công dụng của táo đỏ đối với sức khỏe, dựa trên hình ảnh bạn cung cấp:', '\n**Tiêu đề:** Táo Đỏ: Bí Quyết Trường Thọ và Sức Khỏe Vàng Từ Ngàn Xưa\n\n**Mở đầu:**\n\nTrong bức ảnh, những quả táo đỏ căng mọng, bóng bẩy nằm gọn trong chiếc bát trắng tinh khôi, tựa như những viên ngọc quý được bày biện trên tấm vải lanh mộc mạc. Màu đỏ rực rỡ của chúng không chỉ kích thích vị giác mà còn gợi lên những công dụng tuyệt vời mà loại quả này mang lại cho sức khỏe. Từ ngàn xưa, táo đỏ đã được xem là một vị thuốc quý trong Đông y, và ngày nay, khoa học hiện đại cũng đã chứng minh những lợi ích tuyệt vời của nó đối với cơ thể con người.\n\n**Nội dung:**\n\n**1. Nguồn Dinh Dưỡng Dồi Dào:**\n\nTáo đỏ, còn được gọi là đại táo hay hồng táo, là một loại quả giàu dinh dưỡng. Chúng chứa nhiều vitamin (đặc biệt là vitamin C, vitamin B), khoáng chất (như kali, sắt, canxi, magie), chất xơ và các hợp chất thực vật có lợi.\n\n*   **Vitamin C:** Là một chất chống oxy hóa mạnh mẽ, giúp tăng cường hệ miễn dịch, bảo vệ tế bào khỏi tổn thương và thúc đẩy quá trình sản xuất collagen, giúp da khỏe mạnh.\n*   **Vitamin B:** Đóng vai trò quan trọng trong việc chuyển hóa năng lượng, hỗ trợ chức năng thần kinh và giảm căng thẳng.\n*   **Khoáng chất:** Kali giúp điều hòa huyết áp, sắt cần thiết cho sự hình thành hồng cầu, canxi và magie quan trọng cho sức khỏe xương.\n*   **Chất xơ:** Giúp cải thiện hệ tiêu hóa, ngăn ngừa táo bón và kiểm soát lượng đường trong máu.\n\n**2. Tăng Cường Hệ Miễn Dịch:**\n\nNhờ hàm lượng vitamin C và các chất chống oxy hóa cao, táo đỏ giúp tăng cường hệ miễn dịch, giúp cơ thể chống lại các tác nhân gây bệnh như vi khuẩn, virus và các gốc tự do. Việc ăn táo đỏ thường xuyên có thể giúp bạn giảm nguy cơ mắc các bệnh cảm cúm, nhiễm trùng và các bệnh mãn tính.\n\n**3. Cải Thiện Giấc Ngủ:**\n\nTáo đỏ có tác dụng an thần, giúp giảm căng thẳng, lo âu và cải thiện chất lượng giấc ngủ. Các nghiên cứu đã chỉ ra rằng, các hợp chất trong táo đỏ có thể tác động lên hệ thần kinh, giúp thư giãn và dễ đi vào giấc ngủ hơn. Vì vậy, một tách trà táo đỏ ấm trước khi đi ngủ có thể là một giải pháp tuyệt vời cho những người bị mất ngủ hoặc khó ngủ.\n\n**4. Hỗ Trợ Tiêu Hóa:**\n\nChất xơ trong táo đỏ giúp cải thiện chức năng tiêu hóa, ngăn ngừa táo bón và các vấn đề về đường ruột. Ngoài ra, táo đỏ còn có tác dụng kích thích sản xuất các enzyme tiêu hóa, giúp cơ thể hấp thụ chất dinh dưỡng tốt hơn.\n\n**5. Bảo Vệ Tim Mạch:**\n\nTáo đỏ có chứa kali, một khoáng chất quan trọng giúp điều hòa huyết áp. Ngoài ra, các chất chống oxy hóa trong táo đỏ còn giúp giảm cholesterol xấu (LDL) và ngăn ngừa sự hình thành các mảng bám trong động mạch, từ đó bảo vệ tim mạch và giảm nguy cơ mắc các bệnh tim mạch như xơ vữa động mạch, đau tim và đột quỵ.\n\n**6. Làm Đẹp Da:**\n\nVitamin C và các chất chống oxy hóa trong táo đỏ giúp bảo vệ da khỏi tác hại của các gốc tự do, ngăn ngừa lão hóa và giúp da khỏe mạnh, tươi trẻ. Ngoài ra, táo đỏ còn có tác dụng dưỡng ẩm, giúp da mềm mại và mịn màng hơn.\n\n**7. Bổ Máu:**\n\nTáo đỏ là một nguồn cung cấp sắt tự nhiên, giúp bổ máu và ngăn ngừa thiếu máu. Sắt là một khoáng chất quan trọng cho sự hình thành hồng cầu, giúp vận chuyển oxy đến các tế bào trong cơ thể.\n\n**Cách Sử Dụng Táo Đỏ:**\n\nTáo đỏ có thể được sử dụng theo nhiều cách khác nhau:\n\n*   **Ăn trực tiếp:** Táo đỏ tươi hoặc khô đều có thể ăn trực tiếp như một món ăn vặt.\n*   **Nấu chè:** Táo đỏ là một thành phần phổ biến trong các món chè dưỡng nhan, chè sâm bổ lượng.\n*   **Hầm canh:** Táo đỏ có thể được hầm chung với thịt gà, thịt heo hoặc các loại thảo dược khác để tạo thành món canh bổ dưỡng.\n*   **Pha trà:** Táo đỏ có thể được pha trà uống hàng ngày, giúp tăng cường sức khỏe và cải thiện giấc ngủ.\n*   **Ngâm rượu:** Táo đỏ ngâm rượu là một loại thức uống bổ dưỡng, có tác dụng tăng cường sức khỏe và cải thiện sinh lý.\n\n**Lưu Ý:**\n\nMặc dù táo đỏ có nhiều lợi ích cho sức khỏe, nhưng bạn cũng cần lưu ý một số điều sau:\n\n*   Không nên ăn quá nhiều táo đỏ trong một ngày, vì chúng có thể gây đầy bụng, khó tiêu.\n*   Những người bị tiểu đường nên hạn chế ăn táo đỏ khô, vì chúng có chứa nhiều đường.\n*   Nếu bạn có bất kỳ vấn đề sức khỏe nào, hãy tham khảo ý kiến của bác sĩ trước khi sử dụng táo đỏ.\n\n**Kết luận:**\n\nTáo đỏ là một loại quả quý giá, mang lại nhiều lợi ích tuyệt vời cho sức khỏe. Việc bổ sung táo đỏ vào chế độ ăn uống hàng ngày có thể giúp bạn tăng cường hệ miễn dịch, cải thiện giấc ngủ, hỗ trợ tiêu hóa, bảo vệ tim mạch, làm đẹp da và bổ máu. Hãy tận dụng những công dụng tuyệt vời của táo đỏ để có một cuộc sống khỏe mạnh và hạnh phúc hơn!\n', 'uploads/articles/67b2385a331c9.jpg', '2025-02-17 02:11:22', 6, 1, 1),
(10, 'Tuyệt vời! Dưới đây là một bài báo tôi soạn thảo dựa trên hình ảnh và yêu cầu của bạn:', '\n**Tiêu đề:** **\"Ruby Roman\" – Vẻ Đẹp Lộng Lẫy và Hương Vị Đẳng Cấp Của Giống Nho Đắt Giá Nhất Thế Giới**\n\n**Mở đầu:**\n\nTrong thế giới trái cây đầy màu sắc và hương vị, có một loại nho đặc biệt nổi bật, không chỉ bởi vẻ ngoài quyến rũ mà còn bởi giá trị kinh tế đáng kinh ngạc. Đó chính là \"Ruby Roman\" – giống nho đỏ trứ danh đến từ Nhật Bản, được mệnh danh là \"viên ngọc bích\" của làng nho thế giới. Bức ảnh trước mắt đã phần nào khắc họa được vẻ đẹp lộng lẫy của những chùm nho Ruby Roman, với màu đỏ ruby căng mọng và kích thước ấn tượng.\n\n**Nguồn gốc và đặc điểm độc đáo:**\n\nRuby Roman là giống nho được phát triển tại tỉnh Ishikawa, Nhật Bản, sau hơn 14 năm nghiên cứu và lai tạo. Giống nho này chính thức ra mắt thị trường vào năm 2008 và nhanh chóng trở thành biểu tượng của sự sang trọng và đẳng cấp. Điều gì đã làm nên sự khác biệt của Ruby Roman?\n\n*   **Vẻ ngoài quyến rũ:** Mỗi quả nho Ruby Roman có kích thước lớn, đường kính trung bình khoảng 3cm, tương đương một quả bóng bàn nhỏ. Màu sắc của chúng là màu đỏ ruby rực rỡ, căng bóng, tạo nên một vẻ đẹp khó cưỡng.\n*   **Hương vị tuyệt hảo:** Không chỉ đẹp mắt, Ruby Roman còn sở hữu hương vị ngọt ngào, thanh mát, với độ Brix (chỉ số đo độ ngọt) đạt trên 18%. Vị ngọt này không gắt mà rất dễ chịu, kết hợp với độ mọng nước và lớp vỏ mỏng tang, tạo nên một trải nghiệm ẩm thực khó quên.\n*   **Tiêu chuẩn khắt khe:** Để được gắn mác Ruby Roman, mỗi quả nho phải đáp ứng những tiêu chuẩn vô cùng khắt khe về kích thước, màu sắc, độ ngọt và hình dáng. Những chùm nho không đạt tiêu chuẩn sẽ bị loại bỏ, đảm bảo chỉ những quả nho hoàn hảo nhất mới được bán ra thị trường.\n\n**Quy trình trồng trọt tỉ mỉ:**\n\nĐể tạo ra những chùm nho Ruby Roman chất lượng cao, người trồng phải tuân thủ một quy trình chăm sóc vô cùng tỉ mỉ và công phu. Từ việc chọn đất, bón phân, tưới nước đến tỉa cành, tạo tán, mọi công đoạn đều được thực hiện một cách cẩn thận và khoa học. Đặc biệt, người trồng còn sử dụng những kỹ thuật đặc biệt để kiểm soát ánh sáng và nhiệt độ, giúp nho đạt được màu sắc và hương vị tốt nhất.\n\n**Giá trị kinh tế đáng kinh ngạc:**\n\nChính nhờ sự độc đáo về vẻ ngoài, hương vị và quy trình trồng trọt khắt khe, Ruby Roman trở thành một trong những loại nho đắt giá nhất thế giới. Trong các cuộc đấu giá, một chùm nho Ruby Roman có thể được bán với giá hàng chục nghìn đô la Mỹ. Vào năm 2020, một chùm nho Ruby Roman đã được bán với giá kỷ lục 1,2 triệu yên (khoảng 11.000 đô la Mỹ).\n\n**Ý nghĩa văn hóa và biểu tượng:**\n\nRuby Roman không chỉ là một loại trái cây, mà còn là một biểu tượng của sự sang trọng, đẳng cấp và sự hoàn hảo. Ở Nhật Bản, Ruby Roman thường được dùng làm quà biếu tặng trong những dịp đặc biệt, thể hiện sự trân trọng và tình cảm chân thành đối với người nhận.\n\n**Kết luận:**\n\nRuby Roman là một minh chứng cho sự sáng tạo, tỉ mỉ và khát vọng vươn tới sự hoàn hảo của người Nhật Bản. Dù giá thành cao ngất ngưởng, Ruby Roman vẫn luôn được săn đón bởi những người yêu thích trái cây cao cấp và những ai muốn trải nghiệm hương vị độc đáo của \"viên ngọc bích\" đến từ xứ sở hoa anh đào. Nhìn vào những chùm nho đỏ mọng trong ảnh, chúng ta không chỉ thấy vẻ đẹp của tự nhiên mà còn cảm nhận được cả tâm huyết và sự kỳ công của những người trồng nho.\n', 'uploads/articles/67b2396d1ea64.jpg', '2025-02-17 02:15:57', 1, 1, 0),
(11, 'Tuyệt vời! Dưới đây là một bài báo chi tiết về quả bưởi, dựa trên hình ảnh bạn cung cấp, đáp ứng đầy đủ các yêu cầu của bạn:', '**Tiêu đề:** Bưởi Da Xanh: \"Viên Ngọc Lục Bảo\" của Vườn Trái Cây Việt Nam, Hương Vị Ngọt Ngào Chinh Phục Mọi Thực Khách\n**Mở đầu:**\nTrong thế giới trái cây đa dạng và phong phú của Việt Nam, bưởi da xanh nổi lên như một \"viên ngọc lục bảo\" quý giá, không chỉ bởi vẻ ngoài bắt mắt mà còn bởi hương vị ngọt ngào, thanh mát khó cưỡng. Hình ảnh một trái bưởi da xanh căng tròn, vỏ ngoài xanh mướt, đi kèm với phần ruột hồng đào quyến rũ, đã trở thành biểu tượng quen thuộc trong mâm ngũ quả ngày Tết và là món quà ý nghĩa trong những dịp đặc biệt.\n**Thân bài:**\n**1. Nguồn gốc và đặc điểm nhận dạng:**\nBưởi da xanh là một giống bưởi đặc sản của Việt Nam, có nguồn gốc từ xã Thanh Trà, huyện Mỏ Cày Bắc, tỉnh Bến Tre. Giống bưởi này được lai tạo và phát triển từ những cây bưởi địa phương, mang những đặc tính vượt trội so với các loại bưởi khác.\nĐiểm nổi bật nhất của bưởi da xanh chính là lớp vỏ ngoài màu xanh đậm, ngay cả khi đã chín. Vỏ bưởi mỏng, dễ bóc, khi chín có màu xanh hơi vàng. Phần ruột bên trong có màu hồng đào bắt mắt, các tép bưởi mọng nước, không hạt hoặc rất ít hạt. Hương vị của bưởi da xanh là sự kết hợp hài hòa giữa vị ngọt thanh, chua nhẹ và một chút the mát, tạo nên một trải nghiệm ẩm thực độc đáo và khó quên.\n**2. Giá trị dinh dưỡng và lợi ích sức khỏe:**\nKhông chỉ ngon miệng, bưởi da xanh còn là một nguồn cung cấp dinh dưỡng dồi dào, mang lại nhiều lợi ích cho sức khỏe. Bưởi chứa nhiều vitamin C, vitamin A, các khoáng chất như kali, canxi, magie và chất xơ.\n*   **Tăng cường hệ miễn dịch:** Vitamin C trong bưởi giúp tăng cường hệ miễn dịch, bảo vệ cơ thể khỏi các bệnh nhiễm trùng.\n*   **Tốt cho tim mạch:** Kali trong bưởi giúp điều hòa huyết áp, giảm nguy cơ mắc các bệnh tim mạch.\n*   **Hỗ trợ tiêu hóa:** Chất xơ trong bưởi giúp cải thiện hệ tiêu hóa, ngăn ngừa táo bón.\n*   **Làm đẹp da:** Vitamin A và các chất chống oxy hóa trong bưởi giúp bảo vệ da khỏi tác hại của ánh nắng mặt trời, làm chậm quá trình lão hóa da.\n*   **Giảm cân:** Bưởi có hàm lượng calo thấp, giàu chất xơ, giúp tạo cảm giác no lâu, hỗ trợ quá trình giảm cân.\n**3. Ứng dụng trong ẩm thực và đời sống:**\nBưởi da xanh không chỉ là một loại trái cây tráng miệng thơm ngon mà còn được sử dụng trong nhiều món ăn và thức uống khác nhau. Người ta có thể dùng bưởi để làm gỏi bưởi, chè bưởi, nước ép bưởi hoặc làm nguyên liệu cho các món salad. Vỏ bưởi cũng có thể được tận dụng để làm tinh dầu bưởi, có tác dụng thư giãn, giảm căng thẳng.\nNgoài ra, bưởi da xanh còn là một món quà biếu tặng ý nghĩa trong những dịp lễ Tết, thể hiện sự quan tâm và lời chúc tốt đẹp đến người nhận.\n**4. Phát triển và bảo tồn giống bưởi da xanh:**\nBưởi da xanh là một loại cây trồng mang lại giá trị kinh tế cao cho người nông dân. Tuy nhiên, để đảm bảo chất lượng và duy trì giống bưởi quý này, cần có những biện pháp canh tác khoa học, bảo vệ cây trồng khỏi sâu bệnh và áp dụng các quy trình thu hoạch, bảo quản đúng cách.\n**Kết luận:**\nBưởi da xanh không chỉ là một loại trái cây ngon mà còn là một biểu tượng văn hóa của Việt Nam. Với hương vị ngọt ngào, giá trị dinh dưỡng cao và những lợi ích sức khỏe tuyệt vời, bưởi da xanh xứng đáng là \"viên ngọc lục bảo\" của vườn trái cây Việt Nam, chinh phục trái tim của mọi thực khách. Hãy thưởng thức và trân trọng món quà quý giá mà thiên nhiên ban tặng cho chúng ta.', 'uploads/articles/67b23ce6d28ab.jpg', '2025-02-17 02:30:46', 1, 1, 1),
(12, '## Táo Đỏ: \"Viên Ngọc\" Của Sức Khỏe Phương Đông - Khám Phá Những Lợi Ích Bất Ngờ', 'Táo đỏ, hay còn gọi là hồng táo, không chỉ là một loại quả quen thuộc trong ẩm thực Á Đông mà còn được biết đến như một vị thuốc quý trong y học cổ truyền. Với hương vị ngọt ngào, dễ ăn và những lợi ích sức khỏe tiềm ẩn, táo đỏ ngày càng được ưa chuộng và nghiên cứu rộng rãi. Bài viết này sẽ đi sâu vào khám phá những tác dụng tuyệt vời của táo đỏ đối với sức khỏe con người, từ đó giúp bạn hiểu rõ hơn về loại quả \"viên ngọc\" này.\n**1. Nguồn Dinh Dưỡng Dồi Dào: \"Kho Báu\" Vitamin và Khoáng Chất**\nTáo đỏ không chỉ ngon miệng mà còn là một nguồn cung cấp dồi dào các vitamin và khoáng chất thiết yếu cho cơ thể. Cụ thể, táo đỏ chứa:\n*   **Vitamin C:** Một chất chống oxy hóa mạnh mẽ, giúp tăng cường hệ miễn dịch, bảo vệ tế bào khỏi tổn thương do gốc tự do, và thúc đẩy quá trình sản xuất collagen, giúp da khỏe mạnh.\n*   **Vitamin A:** Quan trọng cho thị lực, chức năng miễn dịch và sự phát triển tế bào.\n*   **Vitamin B:** Hỗ trợ chuyển hóa năng lượng, giúp cơ thể hoạt động hiệu quả.\n*   **Kali:** Giúp điều hòa huyết áp và duy trì cân bằng điện giải trong cơ thể.\n*   **Sắt:** Cần thiết cho việc vận chuyển oxy trong máu, ngăn ngừa thiếu máu.\n*   **Canxi:** Quan trọng cho xương và răng chắc khỏe.\n*   **Chất xơ:** Hỗ trợ tiêu hóa, giúp giảm cholesterol và ổn định đường huyết.\nNgoài ra, táo đỏ còn chứa các hợp chất thực vật có lợi như flavonoid, polyphenol và triterpenoid, có tác dụng chống oxy hóa, chống viêm và bảo vệ tim mạch.\n**2. Tác Dụng \"Thần Kỳ\" Của Táo Đỏ Trong Y Học Cổ Truyền**\nTrong y học cổ truyền, táo đỏ được xem là một vị thuốc có tính ấm, vị ngọt, có tác dụng bổ tỳ vị, dưỡng huyết an thần, giải độc và tăng cường sức đề kháng. Táo đỏ thường được sử dụng để điều trị các bệnh như:\n*   **Suy nhược cơ thể:** Táo đỏ giúp bồi bổ khí huyết, tăng cường sức khỏe, giảm mệt mỏi và suy nhược.\n*   **Mất ngủ:** Táo đỏ có tác dụng an thần, giúp cải thiện giấc ngủ, giảm căng thẳng và lo âu.\n*   **Thiếu máu:** Táo đỏ giàu sắt, giúp bổ sung lượng sắt cần thiết cho cơ thể, ngăn ngừa và điều trị thiếu máu.\n*   **Bệnh tiêu hóa:** Táo đỏ giúp cải thiện chức năng tiêu hóa, giảm táo bón và các vấn đề về đường ruột.\n*   **Các bệnh về da:** Táo đỏ có tác dụng thanh nhiệt giải độc, giúp làm đẹp da, giảm mụn và các bệnh ngoài da.\n**3. Nghiên Cứu Khoa Học Hiện Đại Xác Nhận Lợi Ích Sức Khỏe**\nNhiều nghiên cứu khoa học hiện đại đã chứng minh những lợi ích sức khỏe của táo đỏ, củng cố thêm những kinh nghiệm sử dụng trong y học cổ truyền. Các nghiên cứu cho thấy:\n*   **Tác dụng chống oxy hóa:** Các hợp chất flavonoid và polyphenol trong táo đỏ có khả năng chống oxy hóa mạnh mẽ, giúp bảo vệ tế bào khỏi tổn thương do gốc tự do, ngăn ngừa lão hóa và các bệnh mãn tính.\n*   **Tác dụng chống viêm:** Táo đỏ có tác dụng giảm viêm, giúp giảm đau và sưng tấy trong các bệnh viêm khớp và các bệnh viêm khác.\n*   **Tác dụng bảo vệ tim mạch:** Táo đỏ giúp giảm cholesterol xấu (LDL) và tăng cholesterol tốt (HDL), giúp bảo vệ tim mạch và ngăn ngừa các bệnh tim mạch.\n*   **Tác dụng tăng cường miễn dịch:** Táo đỏ giúp tăng cường hệ miễn dịch, giúp cơ thể chống lại các bệnh nhiễm trùng.\n*   **Tác dụng cải thiện giấc ngủ:** Táo đỏ có tác dụng an thần, giúp cải thiện giấc ngủ và giảm căng thẳng.\n**4. Cách Sử Dụng Táo Đỏ Hiệu Quả và An Toàn**\nTáo đỏ có thể được sử dụng dưới nhiều hình thức khác nhau, như ăn trực tiếp, nấu chè, hầm canh, ngâm rượu hoặc sắc thuốc. Tuy nhiên, cần lưu ý một số điều sau khi sử dụng táo đỏ:\n*   **Liều lượng:** Nên sử dụng táo đỏ với liều lượng vừa phải, không nên ăn quá nhiều vì có thể gây đầy bụng, khó tiêu.\n*   **Đối tượng:** Phụ nữ mang thai và cho con bú, người có bệnh tiểu đường hoặc các bệnh mãn tính khác nên tham khảo ý kiến bác sĩ trước khi sử dụng táo đỏ.\n*   **Chọn táo:** Nên chọn táo đỏ có màu sắc tươi sáng, vỏ mịn, không bị sâu mọt hoặc dập nát.\n**Kết Luận**\nTáo đỏ là một loại quả giàu dinh dưỡng và có nhiều lợi ích sức khỏe. Với những tác dụng tuyệt vời đã được chứng minh, táo đỏ xứng đáng là một \"viên ngọc\" quý giá trong việc chăm sóc sức khỏe. Hãy bổ sung táo đỏ vào chế độ ăn uống hàng ngày để tận hưởng những lợi ích mà nó mang lại, nhưng đừng quên tham khảo ý kiến của các chuyên gia để sử dụng một cách an toàn và hiệu quả nhất.', '', '2025-02-17 02:35:02', 1, 1, 1),
(13, '## Bữa Tiệc Màu Sắc và Hương Vị: Khám Phá Sự Tươi Ngon Từ Thiên Nhiên', '<p>**Mở đầu:** Trong thế giới ẩm thực, kh&ocirc;ng g&igrave; c&oacute; thể so s&aacute;nh được với sự tươi m&aacute;t v&agrave; đa dạng m&agrave; tr&aacute;i c&acirc;y mang lại. Một m&acirc;m tr&aacute;i c&acirc;y được b&agrave;y biện kh&eacute;o l&eacute;o kh&ocirc;ng chỉ l&agrave; một m&oacute;n ăn ngon miệng m&agrave; c&ograve;n l&agrave; một t&aacute;c phẩm nghệ thuật, một lời mời gọi đến với sức khỏe v&agrave; niềm vui. Bức ảnh n&agrave;y ch&iacute;nh l&agrave; một minh chứng sống động cho điều đ&oacute;, một bữa tiệc thị gi&aacute;c v&agrave; vị gi&aacute;c đầy quyến rũ. **Sự Ho&agrave; Quyện Của M&agrave;u Sắc v&agrave; H&igrave;nh D&aacute;ng:** Ngay từ c&aacute;i nh&igrave;n đầu ti&ecirc;n, m&acirc;m tr&aacute;i c&acirc;y n&agrave;y đ&atilde; g&acirc;y ấn tượng mạnh mẽ bởi sự phối hợp m&agrave;u sắc h&agrave;i h&ograve;a v&agrave; đa dạng. M&agrave;u đỏ rực rỡ của d&acirc;u t&acirc;y, m&acirc;m x&ocirc;i v&agrave; lựu đối lập với m&agrave;u xanh m&aacute;t của kiwi, chanh v&agrave; l&aacute; dill. M&agrave;u v&agrave;ng cam của cam, qu&yacute;t, xo&agrave;i v&agrave; đ&agrave;o tạo n&ecirc;n một dải m&agrave;u ấm &aacute;p, trong khi m&agrave;u t&iacute;m than của việt quất v&agrave; m&acirc;m x&ocirc;i đen mang đến sự tương phản th&uacute; vị. Kh&ocirc;ng chỉ vậy, h&igrave;nh d&aacute;ng của c&aacute;c loại tr&aacute;i c&acirc;y cũng được sắp xếp một c&aacute;ch c&oacute; chủ &yacute;. Quả dứa được kho&eacute;t rỗng v&agrave; biến th&agrave;nh một chiếc b&aacute;t đựng đầy ắp c&aacute;c loại quả mọng, tạo n&ecirc;n điểm nhấn trung t&acirc;m cho to&agrave;n bộ m&acirc;m tr&aacute;i c&acirc;y. Những l&aacute;t cam, chanh, kiwi được cắt tỉa kh&eacute;o l&eacute;o, những miếng xo&agrave;i vu&ocirc;ng vắn được xếp cạnh nhau, tất cả tạo n&ecirc;n một bố cục c&acirc;n đối v&agrave; bắt mắt. **Hương Vị Tươi Ngon v&agrave; Bổ Dưỡng:** B&ecirc;n cạnh vẻ đẹp b&ecirc;n ngo&agrave;i, m&acirc;m tr&aacute;i c&acirc;y n&agrave;y c&ograve;n hứa hẹn một trải nghiệm vị gi&aacute;c tuyệt vời. Vị ngọt ng&agrave;o của d&acirc;u t&acirc;y, xo&agrave;i, đ&agrave;o kết hợp với vị chua thanh của chanh, cam, qu&yacute;t tạo n&ecirc;n một sự c&acirc;n bằng ho&agrave;n hảo. Vị ch&aacute;t nhẹ của m&acirc;m x&ocirc;i đen, việt quất, lựu l&agrave;m tăng th&ecirc;m sự phức tạp v&agrave; th&uacute; vị cho m&oacute;n ăn. Kh&ocirc;ng chỉ ngon miệng, c&aacute;c loại tr&aacute;i c&acirc;y n&agrave;y c&ograve;n rất gi&agrave;u vitamin, kho&aacute;ng chất v&agrave; chất xơ, mang lại nhiều lợi &iacute;ch cho sức khỏe. D&acirc;u t&acirc;y v&agrave; m&acirc;m x&ocirc;i chứa nhiều vitamin C, gi&uacute;p tăng cường hệ miễn dịch. Xo&agrave;i v&agrave; đ&agrave;o gi&agrave;u vitamin A, tốt cho thị lực. Cam, qu&yacute;t chứa nhiều kali, gi&uacute;p điều h&ograve;a huyết &aacute;p. Việt quất v&agrave; m&acirc;m x&ocirc;i đen chứa nhiều chất chống oxy h&oacute;a, gi&uacute;p bảo vệ tế b&agrave;o khỏi tổn thương. **Sự S&aacute;ng Tạo Trong C&aacute;ch Tr&igrave;nh B&agrave;y:** Điểm đặc biệt của m&acirc;m tr&aacute;i c&acirc;y n&agrave;y c&ograve;n nằm ở sự s&aacute;ng tạo trong c&aacute;ch tr&igrave;nh b&agrave;y. Việc sử dụng l&aacute; dill l&agrave;m điểm nhấn trang tr&iacute; kh&ocirc;ng chỉ l&agrave;m tăng th&ecirc;m vẻ đẹp tự nhi&ecirc;n m&agrave; c&ograve;n mang đến một hương thơm nhẹ nh&agrave;ng, dễ chịu. Quả dứa được kho&eacute;t rỗng v&agrave; biến th&agrave;nh một chiếc b&aacute;t đựng tr&aacute;i c&acirc;y l&agrave; một &yacute; tưởng độc đ&aacute;o v&agrave; đầy t&iacute;nh nghệ thuật. M&acirc;m tr&aacute;i c&acirc;y n&agrave;y được đặt tr&ecirc;n một chiếc thớt gỗ tr&ograve;n, tạo n&ecirc;n một cảm gi&aacute;c gần gũi v&agrave; ấm c&uacute;ng. Chiếc thớt gỗ cũng gi&uacute;p l&agrave;m nổi bật m&agrave;u sắc tươi s&aacute;ng của c&aacute;c loại tr&aacute;i c&acirc;y. Tất cả những chi tiết nhỏ n&agrave;y đều g&oacute;p phần tạo n&ecirc;n một t&aacute;c phẩm ẩm thực ho&agrave;n hảo. **Lời Kết:** M&acirc;m tr&aacute;i c&acirc;y n&agrave;y kh&ocirc;ng chỉ l&agrave; một m&oacute;n ăn ngon miệng m&agrave; c&ograve;n l&agrave; một nguồn cảm hứng bất tận cho những ai y&ecirc;u th&iacute;ch sự s&aacute;ng tạo v&agrave; vẻ đẹp tự nhi&ecirc;n. N&oacute; l&agrave; một lời nhắc nhở về tầm quan trọng của việc ăn uống l&agrave;nh mạnh v&agrave; tận hưởng những điều tốt đẹp m&agrave; cuộc sống mang lại. H&atilde;y d&agrave;nh thời gian để tạo ra những bữa tiệc tr&aacute;i c&acirc;y đầy m&agrave;u sắc v&agrave; hương vị, để chia sẻ niềm vui v&agrave; sức khỏe với những người th&acirc;n y&ecirc;u.</p>\r\n', 'uploads/articles/67b23e32ac8b2.jpg', '2025-02-17 02:36:18', 8, 1, 1),
(14, 'trái cây tốt cho sức khỏe', '<p>ase &aacute;gesfhrgjthgjegwerqwerqwaas</p>\r\n', 'uploads/articles/67b242c05ed38.jpg', '2025-02-17 02:55:44', 1, 0, 0),
(15, 'trái cây tốt cho sức khỏe', '<p>ase &aacute;gesfhrgjthgjegwerqwerqwaas</p>\r\n', 'uploads/articles/67b242ceb3cd0.jpg', '2025-02-17 02:55:58', 1, 0, 0),
(16, 'trái cây tốt cho sức khỏe', '<p>ase &aacute;gesfhrgjthgjegwerqwerqwaas</p>\r\n', 'uploads/articles/67b2430d166e3.jpg', '2025-02-17 02:57:01', 1, 0, 0),
(17, '**\"Bí Quyết Vàng\" Chọn Trái Cây Cho Bé Yêu: Tăng Cường Sức Khỏe, Phát Triển Toàn Diện**', 'Trái cây không chỉ là món ăn vặt ngon miệng mà còn là nguồn dinh dưỡng vô giá, đóng vai trò quan trọng trong sự phát triển toàn diện của trẻ nhỏ. Tuy nhiên, không phải loại trái cây nào cũng phù hợp với mọi lứa tuổi và thể trạng của bé. Bài viết này sẽ \"bật mí\" những loại trái cây \"vàng\" mà cha mẹ nên ưu tiên bổ sung vào thực đơn hàng ngày của con, giúp bé yêu khỏe mạnh, thông minh và tràn đầy năng lượng.\n**I. Tại Sao Trái Cây Lại Quan Trọng Đối Với Trẻ Em?**\nTrái cây chứa đựng một \"kho tàng\" vitamin, khoáng chất, chất xơ và các chất chống oxy hóa thiết yếu cho sự phát triển của trẻ. Vitamin C giúp tăng cường hệ miễn dịch, chống lại bệnh tật. Vitamin A hỗ trợ thị lực, bảo vệ da. Chất xơ thúc đẩy hệ tiêu hóa khỏe mạnh, ngăn ngừa táo bón. Các chất chống oxy hóa giúp bảo vệ tế bào khỏi tổn thương, giảm nguy cơ mắc các bệnh mãn tính.\nNgoài ra, trái cây còn cung cấp năng lượng tự nhiên, giúp bé hoạt động vui chơi cả ngày mà không lo mệt mỏi. Hương vị ngọt ngào, màu sắc bắt mắt của trái cây cũng kích thích vị giác của bé, giúp bé ăn ngon miệng hơn.\n**II. \"Điểm Danh\" Những Loại Trái Cây \"Vàng\" Cho Bé**\n1. **Chuối:** \"Siêu thực phẩm\" dễ tiêu hóa, giàu kali, giúp duy trì huyết áp ổn định, hỗ trợ chức năng tim mạch. Chuối còn cung cấp năng lượng tức thời, là lựa chọn tuyệt vời cho bé trước khi vận động.\n2. **Táo:** \"Bác sĩ\" tự nhiên, giàu chất xơ, giúp cải thiện tiêu hóa, ngăn ngừa táo bón. Táo còn chứa quercetin, một chất chống oxy hóa mạnh mẽ, giúp bảo vệ tế bào não.\n3. **Cam, quýt:** \"Vũ khí\" tăng cường hệ miễn dịch, giàu vitamin C, giúp chống lại cảm lạnh, cảm cúm. Cam, quýt còn chứa folate, một loại vitamin B quan trọng cho sự phát triển tế bào.\n4. **Dâu tây, việt quất, mâm xôi:** \"Kho\" chất chống oxy hóa, giúp bảo vệ tế bào khỏi tổn thương, giảm nguy cơ mắc các bệnh mãn tính. Các loại quả mọng này còn chứa vitamin K, cần thiết cho quá trình đông máu.\n5. **Xoài:** \"Nguồn\" vitamin A dồi dào, giúp cải thiện thị lực, bảo vệ da. Xoài còn chứa vitamin C, chất xơ và các khoáng chất khác, rất tốt cho sức khỏe tổng thể.\n6. **Bơ:** \"Chất béo\" lành mạnh, giàu axit béo không bão hòa đơn, giúp phát triển não bộ, tăng cường trí nhớ. Bơ còn chứa vitamin E, một chất chống oxy hóa mạnh mẽ, giúp bảo vệ da.\n7. **Kiwi:** \"Nhà vô địch\" vitamin C, giàu vitamin C hơn cả cam. Kiwi còn chứa vitamin K, vitamin E, kali và chất xơ, rất tốt cho sức khỏe tim mạch, tiêu hóa và hệ miễn dịch.\n**III. Lưu Ý Khi Cho Bé Ăn Trái Cây**\n*   **Lựa chọn trái cây tươi, sạch, an toàn:** Ưu tiên trái cây theo mùa, có nguồn gốc rõ ràng, đảm bảo không chứa hóa chất độc hại.\n*   **Rửa sạch trái cây trước khi ăn:** Loại bỏ bụi bẩn, vi khuẩn và thuốc trừ sâu còn sót lại trên bề mặt trái cây.\n*   **Gọt vỏ, bỏ hạt:** Đối với trẻ nhỏ, nên gọt vỏ, bỏ hạt để tránh bé bị hóc.\n*   **Cắt trái cây thành miếng nhỏ:** Giúp bé dễ ăn và dễ tiêu hóa.\n*   **Cho bé ăn trái cây đa dạng:** Bổ sung nhiều loại trái cây khác nhau để đảm bảo bé nhận được đầy đủ các chất dinh dưỡng cần thiết.\n*   **Không ép bé ăn:** Hãy để bé tự khám phá và lựa chọn loại trái cây mình yêu thích.\n*   **Tham khảo ý kiến bác sĩ:** Nếu bé có tiền sử dị ứng hoặc các vấn đề sức khỏe khác, hãy tham khảo ý kiến bác sĩ trước khi cho bé ăn trái cây.\n**IV. Tổng Kết**\nTrái cây là \"người bạn đồng hành\" không thể thiếu trong hành trình phát triển của trẻ. Bằng cách lựa chọn những loại trái cây \"vàng\" và cho bé ăn đúng cách, cha mẹ có thể giúp bé yêu khỏe mạnh, thông minh và tràn đầy năng lượng để khám phá thế giới xung quanh. Hãy biến việc ăn trái cây trở thành niềm vui của bé, để bé yêu lớn lên khỏe mạnh và hạnh phúc mỗi ngày!', 'uploads/articles/67b2453401867.jpg', '2025-02-17 03:06:12', 1, 1, 1),
(18, 'Tuyệt vời! Dựa trên yêu cầu của bạn và hình ảnh cung cấp (mặc dù hình ảnh là táo tàu chứ không phải sầu riêng), tôi sẽ viết một bài báo mang tính chất hài hước, châm biếm và sử dụng hình ảnh táo tàu để làm nổi bật sự tương phản với chủ đề chính là sầu riê', '**Tiêu đề:** Táo Tàu Ngọt Ngào Chống Lại \"Bom Thúi\": Cuộc Chiến Hương Vị Không Hồi Kết mang tên Sầu Riêng\n**Mở đầu:**\nTrong thế giới trái cây đầy màu sắc và hương vị, có một loại quả luôn gây tranh cãi nảy lửa, chia rẽ lòng người hơn cả vấn đề chính trị: sầu riêng. Người yêu thì say đắm, kẻ ghét thì bịt mũi chạy dài. Giữa \"chiến trường\" hương vị ấy, những quả táo tàu nhỏ bé, ngọt ngào bỗng trở thành biểu tượng của sự an toàn, dễ chịu, một \"ốc đảo\" yên bình giữa cơn bão sầu riêng.\n**Thân bài:**\n*   **Sầu Riêng: Yêu Hay Ghét, Không Có Chuyện Lửng Lơ:**\nSầu riêng, với lớp vỏ gai góc xù xì và mùi hương đặc trưng \"không lẫn vào đâu được,\" từ lâu đã là một phần không thể thiếu của văn hóa ẩm thực Đông Nam Á. Người ta ví von nó với đủ thứ, từ \"thiên đường bị cấm\" đến \"mùi tất thối trộn lẫn nước hoa Pháp.\" Nhưng dù yêu hay ghét, không ai có thể phủ nhận sức ảnh hưởng mạnh mẽ của nó.\nMùi hương của sầu riêng chứa đựng hàng trăm hợp chất hóa học khác nhau, tạo nên một phức hợp hương vị độc đáo. Một số người cảm nhận được hương caramen ngọt ngào, vani béo ngậy, trong khi những người khác lại chỉ thấy mùi hành tây thối rữa, mốc meo khó chịu. Sự khác biệt này có lẽ nằm ở gen di truyền, trải nghiệm cá nhân và cả yếu tố văn hóa.\n*   **Táo Tàu: Sự Lựa Chọn An Toàn và Dễ Chịu:**\nTrong khi sầu riêng gây ra những cuộc tranh cãi bất tận, táo tàu lại là một lựa chọn an toàn, dễ chịu hơn nhiều. Với vẻ ngoài đỏ au, căng mọng và vị ngọt thanh mát, táo tàu dễ dàng chinh phục trái tim của mọi người. Mùi hương của nó nhẹ nhàng, thoang thoảng, không gây khó chịu cho bất kỳ ai.\nNhìn vào đĩa táo tàu đầy đặn (như trong ảnh), ta thấy sự tương phản rõ rệt với sự \"ồn ào\" của sầu riêng. Táo tàu tượng trưng cho sự hòa bình, ổn định, một lựa chọn an toàn cho những ai không muốn mạo hiểm với những trải nghiệm hương vị quá mạnh mẽ.\n*   **Cuộc Chiến Hương Vị: So Sánh và Đối Chiếu:**\nHãy tưởng tượng bạn đang ở một bữa tiệc. Một bên là đĩa sầu riêng thơm lừng (hoặc \"thúi um\"), một bên là đĩa táo tàu đỏ au. Bạn sẽ chọn gì?\nNếu bạn là một người thích phiêu lưu, muốn khám phá những điều mới lạ, sầu riêng chắc chắn sẽ là lựa chọn hàng đầu. Nhưng nếu bạn chỉ muốn thưởng thức một món ăn ngon miệng, dễ chịu, không gây tranh cãi, táo tàu sẽ là người bạn đồng hành lý tưởng.\nSự khác biệt giữa sầu riêng và táo tàu không chỉ nằm ở hương vị mà còn ở cách chúng ta tiếp cận chúng. Sầu riêng đòi hỏi sự cởi mở, chấp nhận và một chút \"tinh thần thép\" để vượt qua những ấn tượng ban đầu. Táo tàu, ngược lại, dễ dàng chiếm được cảm tình của mọi người ngay từ cái nhìn đầu tiên.\n*   **Bài Học Từ Những Trái Cây:**\nCuộc tranh cãi về sầu riêng không chỉ là về hương vị. Nó còn là về sự khác biệt, về việc chấp nhận những điều không quen thuộc, và về việc tôn trọng sở thích cá nhân. Không ai có quyền phán xét người khác chỉ vì họ không thích sầu riêng (hoặc thích nó một cách cuồng nhiệt).\nTáo tàu, với sự ngọt ngào và dễ chịu của mình, nhắc nhở chúng ta về những điều đơn giản, quen thuộc trong cuộc sống. Đôi khi, sự an toàn và ổn định cũng là một lựa chọn tốt.\n**Kết luận:**\nDù bạn là fan của sầu riêng hay táo tàu, điều quan trọng nhất là hãy thưởng thức những gì mình yêu thích và tôn trọng sự lựa chọn của người khác. Thế giới trái cây, giống như cuộc sống, sẽ trở nên thú vị hơn khi có sự đa dạng và khác biệt. Và biết đâu, một ngày nào đó, bạn sẽ thay đổi quan điểm về sầu riêng và khám phá ra những điều tuyệt vời ẩn chứa bên trong \"bom thúi\" ấy. Còn nếu không, táo tàu vẫn luôn ở đó, ngọt ngào và dễ chịu, sẵn sàng làm hài lòng bạn bất cứ lúc nào.', 'uploads/articles/67b246d06abdd.jpg', '2025-02-17 03:13:04', 3, 1, 0),
(19, '## Trái Cây \"Vàng\" Cho Tuổi Vàng: Bí Quyết Sống Khỏe Mạnh, An Vui', '**(Ảnh: Mâm trái cây đa dạng màu sắc, tươi ngon)**\n**Hà Nội, [Ngày tháng năm]** - Khi tuổi tác ngày càng cao, việc duy trì một chế độ dinh dưỡng hợp lý trở nên vô cùng quan trọng đối với sức khỏe của người cao tuổi. Trái cây tươi ngon, giàu vitamin và khoáng chất, đóng vai trò then chốt trong việc tăng cường sức đề kháng, phòng ngừa bệnh tật và kéo dài tuổi thọ. Tuy nhiên, không phải loại trái cây nào cũng phù hợp với thể trạng của người già. Vậy, đâu là những loại trái cây \"vàng\" mà người cao tuổi nên ưu tiên lựa chọn?\n**1. Tại Sao Trái Cây Lại Quan Trọng Đối Với Người Cao Tuổi?**\nTuổi tác kéo theo sự suy giảm chức năng của nhiều cơ quan trong cơ thể, khiến người cao tuổi dễ mắc các bệnh mãn tính như tim mạch, tiểu đường, loãng xương... Trái cây là nguồn cung cấp dồi dào các chất dinh dưỡng thiết yếu, giúp:\n*   **Tăng cường hệ miễn dịch:** Vitamin C, vitamin A và các chất chống oxy hóa trong trái cây giúp bảo vệ cơ thể khỏi các tác nhân gây bệnh.\n*   **Cải thiện hệ tiêu hóa:** Chất xơ trong trái cây giúp ngăn ngừa táo bón, một vấn đề thường gặp ở người cao tuổi.\n*   **Bảo vệ tim mạch:** Kali, magie và các chất chống oxy hóa trong trái cây giúp điều hòa huyết áp, giảm cholesterol xấu và phòng ngừa các bệnh tim mạch.\n*   **Ngăn ngừa loãng xương:** Vitamin K, canxi và các khoáng chất khác trong trái cây giúp duy trì mật độ xương, giảm nguy cơ loãng xương và gãy xương.\n*   **Cải thiện trí nhớ:** Các chất chống oxy hóa trong trái cây giúp bảo vệ tế bào não, cải thiện trí nhớ và phòng ngừa các bệnh thoái hóa thần kinh.\n**2. Những Loại Trái Cây \"Vàng\" Dành Cho Người Cao Tuổi:**\n*   **Chuối:** Giàu kali, magie và chất xơ, chuối giúp điều hòa huyết áp, giảm chuột rút và cải thiện hệ tiêu hóa. Chuối mềm, dễ tiêu hóa, rất phù hợp với người cao tuổi có vấn đề về răng miệng.\n*   **Táo:** Chứa nhiều chất xơ, vitamin C và các chất chống oxy hóa, táo giúp giảm cholesterol xấu, tăng cường hệ miễn dịch và bảo vệ tim mạch.\n*   **Cam, quýt:** Giàu vitamin C, cam quýt giúp tăng cường hệ miễn dịch, giảm nguy cơ mắc các bệnh nhiễm trùng và bảo vệ da khỏi tác hại của ánh nắng mặt trời.\n*   **Bưởi:** Chứa nhiều vitamin C, kali và chất xơ, bưởi giúp điều hòa huyết áp, giảm cholesterol xấu và cải thiện hệ tiêu hóa. Tuy nhiên, cần lưu ý tương tác thuốc khi sử dụng bưởi nếu người cao tuổi đang điều trị bệnh.\n*   **Đu đủ:** Giàu vitamin A, vitamin C và chất xơ, đu đủ giúp cải thiện thị lực, tăng cường hệ miễn dịch và cải thiện hệ tiêu hóa. Đu đủ chín mềm, dễ tiêu hóa, rất phù hợp với người cao tuổi.\n*   **Bơ:** Giàu chất béo không bão hòa đơn, vitamin E và kali, bơ giúp bảo vệ tim mạch, cải thiện trí nhớ và giảm nguy cơ mắc bệnh tiểu đường.\n*   **Các loại quả mọng (dâu tây, việt quất, mâm xôi...):** Giàu chất chống oxy hóa, các loại quả mọng giúp bảo vệ tế bào não, cải thiện trí nhớ và phòng ngừa các bệnh thoái hóa thần kinh.\n**3. Lưu Ý Khi Lựa Chọn Và Sử Dụng Trái Cây Cho Người Cao Tuổi:**\n*   **Chọn trái cây tươi ngon, có nguồn gốc rõ ràng:** Tránh mua trái cây bị dập nát, có dấu hiệu hư hỏng hoặc không rõ nguồn gốc.\n*   **Rửa sạch trái cây trước khi ăn:** Ngâm trái cây trong nước muối loãng hoặc dung dịch rửa trái cây chuyên dụng để loại bỏ các chất bẩn và hóa chất.\n*   **Cắt trái cây thành miếng nhỏ, dễ ăn:** Đối với người cao tuổi có vấn đề về răng miệng, nên cắt trái cây thành miếng nhỏ hoặc xay sinh tố để dễ dàng tiêu hóa.\n*   **Ăn trái cây với lượng vừa phải:** Không nên ăn quá nhiều trái cây cùng một lúc, đặc biệt là các loại trái cây có hàm lượng đường cao.\n*   **Tham khảo ý kiến bác sĩ:** Nếu người cao tuổi đang mắc các bệnh mãn tính, nên tham khảo ý kiến bác sĩ về loại trái cây và lượng dùng phù hợp.\n**4. Kết Luận:**\nTrái cây là một phần không thể thiếu trong chế độ dinh dưỡng của người cao tuổi. Việc lựa chọn và sử dụng trái cây đúng cách sẽ giúp tăng cường sức khỏe, phòng ngừa bệnh tật và kéo dài tuổi thọ. Hãy ưu tiên những loại trái cây \"vàng\" được liệt kê ở trên và tuân thủ các lưu ý quan trọng để đảm bảo sức khỏe tốt nhất cho người thân yêu của bạn. Một chế độ ăn uống cân bằng, kết hợp với vận động hợp lý và tinh thần lạc quan, sẽ giúp người cao tuổi tận hưởng cuộc sống trọn vẹn và an vui.', 'uploads/articles/67b24713cf35d.jpg', '2025-02-17 03:14:11', 1, 1, 1),
(20, 'Tuyệt vời! Dưới đây là một bài báo chi tiết về chủ đề lựa chọn trái cây cho phụ nữ mang thai, dựa trên hình ảnh quả bưởi được cung cấp, đáp ứng đầy đủ các yêu cầu của bạn:', '**Tiêu đề:** Bưởi và Bí Quyết Dinh Dưỡng: Lựa Chọn Hoàn Hảo Cho Mẹ Bầu Khỏe Mạnh\n**Mở đầu:**\nMang thai là một hành trình kỳ diệu nhưng cũng đầy thách thức đối với người phụ nữ. Trong giai đoạn này, việc cung cấp đầy đủ dưỡng chất cho cả mẹ và bé là vô cùng quan trọng. Bên cạnh các loại thực phẩm chính, trái cây đóng vai trò thiết yếu trong việc bổ sung vitamin, khoáng chất và chất xơ. Trong số vô vàn các loại trái cây, bưởi nổi lên như một lựa chọn tuyệt vời, mang lại nhiều lợi ích sức khỏe cho phụ nữ mang thai.\n**Bưởi – “Siêu Thực Phẩm” Cho Bà Bầu:**\nNhìn vào hình ảnh trái bưởi xanh mướt, căng tròn, với phần múi hồng đào mọng nước, hẳn ai cũng cảm thấy thèm thuồng. Nhưng bưởi không chỉ ngon miệng mà còn là một kho tàng dinh dưỡng, đặc biệt có lợi cho phụ nữ mang thai:\n*   **Giàu Vitamin C:** Bưởi là nguồn cung cấp vitamin C dồi dào, giúp tăng cường hệ miễn dịch cho mẹ bầu, bảo vệ cơ thể khỏi các bệnh nhiễm trùng thông thường như cảm cúm, ho. Vitamin C còn đóng vai trò quan trọng trong việc hình thành collagen, giúp phát triển xương, răng và da cho thai nhi.\n*   **Nguồn Folate Tự Nhiên:** Folate (vitamin B9) là dưỡng chất vô cùng quan trọng trong giai đoạn đầu thai kỳ, giúp ngăn ngừa các dị tật ống thần kinh ở thai nhi. Bưởi chứa một lượng folate tự nhiên, góp phần đảm bảo sự phát triển khỏe mạnh của bé.\n*   **Chất Xơ Dồi Dào:** Táo bón là một vấn đề phổ biến ở phụ nữ mang thai do sự thay đổi nội tiết tố và áp lực của thai nhi lên hệ tiêu hóa. Bưởi chứa nhiều chất xơ, giúp cải thiện chức năng tiêu hóa, ngăn ngừa táo bón và duy trì hệ vi sinh vật đường ruột khỏe mạnh.\n*   **Kali – Khoáng Chất Thiết Yếu:** Kali là một khoáng chất quan trọng giúp điều hòa huyết áp và duy trì sự cân bằng điện giải trong cơ thể. Phụ nữ mang thai cần bổ sung đủ kali để ngăn ngừa các vấn đề về huyết áp và chuột rút cơ bắp. Bưởi là một nguồn cung cấp kali tự nhiên, an toàn và hiệu quả.\n*   **Chất Chống Oxy Hóa Mạnh Mẽ:** Bưởi chứa nhiều chất chống oxy hóa như lycopene và flavonoid, giúp bảo vệ tế bào khỏi tổn thương do các gốc tự do gây ra. Điều này có thể giúp giảm nguy cơ mắc các bệnh mãn tính như tim mạch, ung thư và tiểu đường.\n**Lưu Ý Khi Ăn Bưởi Trong Thai Kỳ:**\nMặc dù bưởi mang lại nhiều lợi ích, nhưng mẹ bầu cũng cần lưu ý một số điều sau để đảm bảo an toàn:\n*   **Không Ăn Quá Nhiều:** Ăn quá nhiều bưởi có thể gây ra các vấn đề về tiêu hóa như tiêu chảy hoặc ợ nóng. Hãy ăn với lượng vừa phải, khoảng 1-2 múi bưởi mỗi ngày là đủ.\n*   **Chọn Bưởi Tươi Ngon:** Chọn những quả bưởi có vỏ căng bóng, màu sắc tươi sáng, không bị dập nát hoặc có dấu hiệu hư hỏng.\n*   **Rửa Sạch Trước Khi Ăn:** Rửa sạch bưởi dưới vòi nước chảy để loại bỏ bụi bẩn và vi khuẩn trên vỏ.\n*   **Tham Khảo Ý Kiến Bác Sĩ:** Nếu bạn có bất kỳ vấn đề sức khỏe nào, hãy tham khảo ý kiến bác sĩ trước khi ăn bưởi hoặc bất kỳ loại trái cây nào khác.\n*   **Tương Tác Thuốc:** Bưởi có thể tương tác với một số loại thuốc, làm tăng hoặc giảm tác dụng của thuốc. Nếu bạn đang dùng thuốc, hãy hỏi ý kiến bác sĩ trước khi ăn bưởi.\n**Các Loại Trái Cây Khác Tốt Cho Mẹ Bầu:**\nNgoài bưởi, còn có rất nhiều loại trái cây khác tốt cho phụ nữ mang thai:\n*   **Chuối:** Giàu kali, vitamin B6 và chất xơ, giúp giảm ốm nghén và cung cấp năng lượng.\n*   **Cam:** Nguồn vitamin C dồi dào, tăng cường hệ miễn dịch.\n*   **Bơ:** Giàu chất béo lành mạnh, folate và vitamin K, hỗ trợ sự phát triển não bộ của thai nhi.\n*   **Táo:** Cung cấp chất xơ, vitamin và khoáng chất, giúp duy trì sức khỏe tổng thể.\n*   **Xoài:** Giàu vitamin A, vitamin C và folate, tốt cho mắt và hệ miễn dịch.\n**Kết luận:**\nBưởi là một loại trái cây tuyệt vời cho phụ nữ mang thai, mang lại nhiều lợi ích sức khỏe quan trọng. Tuy nhiên, hãy ăn với lượng vừa phải và lưu ý các vấn đề về tương tác thuốc. Bên cạnh bưởi, hãy bổ sung thêm nhiều loại trái cây khác để đảm bảo cung cấp đầy đủ dưỡng chất cho cả mẹ và bé trong suốt thai kỳ. Chúc bạn có một thai kỳ khỏe mạnh và hạnh phúc!', 'uploads/articles/67b247601a049.jpg', '2025-02-17 03:15:28', 1, 1, 0);
INSERT INTO `tintuc` (`id_tintuc`, `tieude`, `noidung`, `hinh_anh`, `ngay_dang`, `CategoryID`, `tin_noi_bat`, `luot_xem`) VALUES
(21, '## \"Bầu Bí\" Khỏe Mạnh, Mẹ Vui Vẻ: Bí Quyết Chọn Trái Cây \"Vàng\" Cho Thai Kỳ', 'Mang thai là một hành trình kỳ diệu nhưng cũng đầy thử thách đối với người phụ nữ. Chế độ dinh dưỡng đóng vai trò quan trọng hàng đầu, không chỉ đảm bảo sức khỏe cho mẹ mà còn ảnh hưởng trực tiếp đến sự phát triển của thai nhi. Trong đó, trái cây là nguồn cung cấp vitamin, khoáng chất, chất xơ và các chất chống oxy hóa dồi dào, cần thiết cho cả mẹ và bé. Tuy nhiên, không phải loại trái cây nào cũng phù hợp với phụ nữ mang thai. Vậy, làm thế nào để lựa chọn trái cây \"vàng\" cho thai kỳ, giúp \"bầu bí\" khỏe mạnh và mẹ luôn vui vẻ?\n**1. Tại Sao Trái Cây Lại Quan Trọng Đối Với Phụ Nữ Mang Thai?**\nTrong giai đoạn mang thai, nhu cầu dinh dưỡng của người phụ nữ tăng cao để đáp ứng sự phát triển của thai nhi. Trái cây đóng vai trò quan trọng bởi:\n*   **Cung cấp vitamin và khoáng chất:** Trái cây giàu vitamin C, A, B, E, kali, folate… cần thiết cho sự phát triển hệ thần kinh, xương, răng của thai nhi, đồng thời tăng cường hệ miễn dịch cho cả mẹ và bé.\n*   **Bổ sung chất xơ:** Chất xơ giúp ngăn ngừa táo bón, một vấn đề thường gặp ở phụ nữ mang thai.\n*   **Chất chống oxy hóa:** Các chất chống oxy hóa trong trái cây bảo vệ tế bào khỏi tổn thương, giảm nguy cơ mắc các bệnh mãn tính.\n*   **Năng lượng tự nhiên:** Đường tự nhiên trong trái cây cung cấp năng lượng cho mẹ bầu, giúp giảm mệt mỏi.\n**2. Những Loại Trái Cây \"Vàng\" Nên Bổ Sung Trong Thai Kỳ:**\nDựa trên hình ảnh một mâm trái cây tươi ngon và đa dạng, chúng ta có thể tham khảo một số loại trái cây đặc biệt tốt cho phụ nữ mang thai:\n*   **Cam, quýt:** Giàu vitamin C, giúp tăng cường hệ miễn dịch, hỗ trợ hấp thu sắt và ngăn ngừa cảm lạnh.\n*   **Dâu tây, mâm xôi, việt quất:** Nguồn cung cấp vitamin C, folate và chất chống oxy hóa dồi dào, giúp bảo vệ tế bào và giảm nguy cơ dị tật ống thần kinh ở thai nhi.\n*   **Kiwi:** Chứa vitamin C, K, E, folate và chất xơ, hỗ trợ hệ tiêu hóa và tăng cường sức khỏe tim mạch.\n*   **Xoài:** Giàu vitamin A, C, folate và chất xơ, giúp tăng cường thị lực, hệ miễn dịch và ngăn ngừa táo bón.\n*   **Bưởi:** Cung cấp vitamin C, kali và lycopene, giúp tăng cường hệ miễn dịch, điều hòa huyết áp và bảo vệ tim mạch.\n*   **Chanh, chanh dây:** Giúp giảm ốm nghén, buồn nôn và cung cấp vitamin C.\n*   **Táo:** Chứa chất xơ, vitamin và khoáng chất, giúp điều hòa đường huyết và giảm nguy cơ mắc bệnh tiểu đường thai kỳ.\n*   **Bơ:** Nguồn cung cấp chất béo không bão hòa đơn tốt cho tim mạch, vitamin K và folate, hỗ trợ phát triển não bộ của thai nhi.\n*   **Lựu:** Giàu vitamin K, C và chất chống oxy hóa, giúp bảo vệ tế bào và tăng cường hệ miễn dịch.\n*   **Dưa hấu:** Cung cấp nước, vitamin và khoáng chất, giúp giảm phù nề và giải nhiệt.\n**3. Lưu Ý Khi Chọn Và Sử Dụng Trái Cây:**\n*   **Chọn trái cây tươi ngon, có nguồn gốc rõ ràng:** Ưu tiên trái cây theo mùa, không bị dập nát, hư hỏng.\n*   **Rửa sạch trái cây trước khi ăn:** Loại bỏ bụi bẩn, thuốc trừ sâu và vi khuẩn.\n*   **Ăn đa dạng các loại trái cây:** Đảm bảo cung cấp đầy đủ các loại vitamin và khoáng chất cần thiết.\n*   **Không nên ăn quá nhiều trái cây ngọt:** Tránh tăng cân quá mức và nguy cơ mắc bệnh tiểu đường thai kỳ.\n*   **Tham khảo ý kiến bác sĩ:** Nếu bạn có bất kỳ vấn đề sức khỏe nào, hãy tham khảo ý kiến bác sĩ để được tư vấn chế độ ăn uống phù hợp.\n**4. Một Vài Gợi Ý Thú Vị:**\n*   **Sinh tố trái cây:** Kết hợp các loại trái cây yêu thích để tạo ra những ly sinh tố thơm ngon và bổ dưỡng.\n*   **Salad trái cây:** Trộn các loại trái cây với sữa chua hoặc mật ong để có một món ăn nhẹ lành mạnh.\n*   **Trái cây tươi tráng miệng:** Thay vì ăn bánh kẹo, hãy thưởng thức trái cây tươi sau bữa ăn.\n*   **Trái cây dầm:** Món ăn vặt quen thuộc với nhiều loại trái cây khác nhau, giúp giải nhiệt và bổ sung vitamin.\n**Kết luận:**\nTrái cây là một phần không thể thiếu trong chế độ dinh dưỡng của phụ nữ mang thai. Việc lựa chọn trái cây phù hợp, đa dạng và sử dụng đúng cách sẽ giúp \"bầu bí\" khỏe mạnh, mẹ luôn vui vẻ và thai nhi phát triển toàn diện. Hãy biến hành trình mang thai trở thành một trải nghiệm tuyệt vời với những loại trái cây \"vàng\" bạn nhé!', 'uploads/articles/67b2477fe34e7.jpg', '2025-02-17 03:15:59', 1, 1, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `UserID` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `Address` text DEFAULT NULL,
  `PhoneNumber` varchar(20) DEFAULT NULL,
  `Role` enum('Customer','Admin') NOT NULL,
  `Status` enum('Active','Locked') DEFAULT 'Active',
  `MembershipPoints` int(11) DEFAULT 0,
  `RegisterDate` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`UserID`, `Username`, `Password`, `Email`, `FullName`, `Address`, `PhoneNumber`, `Role`, `Status`, `MembershipPoints`, `RegisterDate`) VALUES
(1, 'phongnguyen', '$2y$10$AH36K97YA2sEEF7.DIiSculixOkGLzXbHRRjeHwMknrhm.BaKQgDy', 'nchd3012@gmail.com', 'nguyen hoang cao phong', 'dai hoc can tho', '0393570534', 'Customer', 'Active', 0, '2025-01-22 03:31:21'),
(2, 'admin', '$2y$10$eRspwNj0hDFy.MeWEz5ktOcF8IyXOxNKF1goNH2JrvfAkrOBbgQwC', 'admin@gmail.com', 'Administrator', NULL, NULL, 'Admin', 'Active', 0, '2025-01-22 03:36:13'),
(3, 'customer1', '123', 'customer1@example.com', 'Nguyễn Văn A', '456 Đường XYZ', '0909876543', 'Customer', 'Active', 100, '2023-11-20 10:00:00'),
(4, 'customer2', '123', 'customer2@example.com', 'Trần Thị B', '789 Đường QWE', '0908112233', 'Customer', 'Active', 50, '2023-11-25 14:00:00'),
(5, 'phong123', '$2y$10$SY6SFZSs/QE6RaFAT0o3Y.wz1z66yeIOruUrdhqPh1NH4dL8ltD9i', 'phong123@gmail.com', 'phong123', 'Trường THPT Nguyễn Hữu Cảnh, Nguyễn Hữu Cảnh, tt. Chợ Mới, Chợ Mới, An Giang', '0123456789', 'Customer', 'Active', 0, '2025-02-18 05:35:29'),
(6, 'dhyd', '$2y$10$ejCBT6ZWXo8vkblBgKl7U.HSa1mRyYUsfleQgMuRNfRLBG9/2Ew6m', 'dhyd@gmail.com', 'dhyd', 'Cổng Định An, Đại học Y dược Cần Thơ, 179 Nguyễn Văn Cừ, Phường An Khánh, Quận Ninh Kiều, Thành phố Cần Thơ', '0123456789', 'Customer', 'Active', 0, '2025-02-18 05:54:59'),
(7, 'huynhtran', '$2y$10$5KPh.gSJKQlJxeSaZ1CcSu4l26oMUi67ZnDrbO6ShzmpsNEpk/udm', 'huynhtran123b@gmail.com', 'Huỳnh Thị Huyền Trân', 'Cầu Cần Thơ, Phường Hưng Phú, Quận Cái Răng, Thành phố Cần Thơ', '0123456789', 'Customer', 'Active', 0, '2025-02-19 08:33:21');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `usersurveys`
--

CREATE TABLE `usersurveys` (
  `SurveyID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `WorkStyle` text DEFAULT NULL,
  `PreferredCategories` text DEFAULT NULL,
  `PriceRange` varchar(50) DEFAULT NULL,
  `Urgency` varchar(50) DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `usersurveys`
--

INSERT INTO `usersurveys` (`SurveyID`, `UserID`, `WorkStyle`, `PreferredCategories`, `PriceRange`, `Urgency`, `CreatedAt`) VALUES
(1, 1, 'minimalist', '1', 'low', 'planned', '2025-02-10 20:14:43'),
(2, 1, 'minimalist', '1', 'low', 'planned', '2025-02-10 20:15:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wastage`
--

CREATE TABLE `wastage` (
  `WastageID` int(11) NOT NULL,
  `ProductID` int(11) NOT NULL,
  `Quantity` decimal(10,2) NOT NULL,
  `WastageDate` datetime DEFAULT current_timestamp(),
  `Reason` text DEFAULT NULL,
  `HandlingMethod` varchar(100) DEFAULT NULL,
  `Cost` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Chỉ mục cho bảng `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`InventoryID`),
  ADD KEY `inventory_ibfk_1` (`ProductID`);

--
-- Chỉ mục cho bảng `lienhe`
--
ALTER TABLE `lienhe`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `membershiplevels`
--
ALTER TABLE `membershiplevels`
  ADD PRIMARY KEY (`LevelID`);

--
-- Chỉ mục cho bảng `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD PRIMARY KEY (`OrderDetailID`),
  ADD KEY `OrderID` (`OrderID`),
  ADD KEY `orderdetails_ibfk_2` (`ProductID`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `UserID` (`UserID`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`ProductID`),
  ADD KEY `CategoryID` (`CategoryID`),
  ADD KEY `SupplierID` (`SupplierID`);

--
-- Chỉ mục cho bảng `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`PromotionID`);

--
-- Chỉ mục cho bảng `qualitycontrol`
--
ALTER TABLE `qualitycontrol`
  ADD PRIMARY KEY (`CheckID`),
  ADD KEY `qualitycontrol_ibfk_1` (`ProductID`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`ReviewID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `OrderID` (`OrderID`),
  ADD KEY `reviews_ibfk_2` (`ProductID`);

--
-- Chỉ mục cho bảng `shippingmethods`
--
ALTER TABLE `shippingmethods`
  ADD PRIMARY KEY (`ShippingMethodID`);

--
-- Chỉ mục cho bảng `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`SubscriptionID`),
  ADD KEY `UserID` (`UserID`);

--
-- Chỉ mục cho bảng `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`SupplierID`);

--
-- Chỉ mục cho bảng `tintuc`
--
ALTER TABLE `tintuc`
  ADD PRIMARY KEY (`id_tintuc`),
  ADD KEY `CategoryID` (`CategoryID`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Chỉ mục cho bảng `usersurveys`
--
ALTER TABLE `usersurveys`
  ADD PRIMARY KEY (`SurveyID`);

--
-- Chỉ mục cho bảng `wastage`
--
ALTER TABLE `wastage`
  ADD PRIMARY KEY (`WastageID`),
  ADD KEY `wastage_ibfk_1` (`ProductID`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `inventory`
--
ALTER TABLE `inventory`
  MODIFY `InventoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `lienhe`
--
ALTER TABLE `lienhe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `membershiplevels`
--
ALTER TABLE `membershiplevels`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `orderdetails`
--
ALTER TABLE `orderdetails`
  MODIFY `OrderDetailID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT cho bảng `promotions`
--
ALTER TABLE `promotions`
  MODIFY `PromotionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `qualitycontrol`
--
ALTER TABLE `qualitycontrol`
  MODIFY `CheckID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `ReviewID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `shippingmethods`
--
ALTER TABLE `shippingmethods`
  MODIFY `ShippingMethodID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `SubscriptionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `SupplierID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `tintuc`
--
ALTER TABLE `tintuc`
  MODIFY `id_tintuc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `usersurveys`
--
ALTER TABLE `usersurveys`
  MODIFY `SurveyID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `wastage`
--
ALTER TABLE `wastage`
  MODIFY `WastageID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD CONSTRAINT `orderdetails_ibfk_1` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`),
  ADD CONSTRAINT `orderdetails_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`);

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `categories` (`CategoryID`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`SupplierID`) REFERENCES `suppliers` (`SupplierID`);

--
-- Các ràng buộc cho bảng `qualitycontrol`
--
ALTER TABLE `qualitycontrol`
  ADD CONSTRAINT `qualitycontrol_ibfk_1` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`);

--
-- Các ràng buộc cho bảng `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`);

--
-- Các ràng buộc cho bảng `tintuc`
--
ALTER TABLE `tintuc`
  ADD CONSTRAINT `tintuc_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `categories` (`CategoryID`);

--
-- Các ràng buộc cho bảng `wastage`
--
ALTER TABLE `wastage`
  ADD CONSTRAINT `wastage_ibfk_1` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
