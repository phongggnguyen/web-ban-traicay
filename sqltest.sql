

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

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
(1, 'Trái cây nhiệt đới 1', 'Các loại trái cây đặc trưng vùng nhiệt đới 1', 'uploads/1738261553_nho.jpg'),
(2, 'Trái cây nhập khẩu', 'Trái cây nhập khẩu từ các nước', NULL),
(3, 'Trái cây theo mùa', 'Trái cây theo mùa vụ trong năm', NULL),
(5, 'Giỏ trái cây quà tặng', 'Các loại giỏ trái cây được thiết kế đẹp', NULL),
(6, 'Combo trái cây', 'Các gói combo trái cây tiết kiệm', NULL),
(8, 'ngũ quả trái cây', 'ngày tết', 'uploads/1738261294_img1.jpg');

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
(40, 38, 11, 1, 12000.00, 12000.00);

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
  `PaymentDate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`OrderID`, `UserID`, `OrderDate`, `TotalAmount`, `ShippingAddress`, `PhoneNumber`, `Email`, `PaymentMethod`, `OrderStatus`, `DeliveryTime`, `StorageNotes`, `GiftWrapping`, `GiftMessage`, `PreferredRipeness`, `PaymentStatus`, `MomoTransactionId`, `VNPayTransactionId`, `PaymentDate`) VALUES
(10, 2, '2023-11-28 08:30:00', 120000.00, '456 Đường XYZ', '0909876543', 'customer1@example.com', 'COD', 'Đã hủy', '2023-11-29 10:00:00', 'Giữ mát', 0, NULL, 'Chín vừa', 'Pending', NULL, NULL, NULL),
(11, 3, '2023-11-29 14:00:00', 300000.00, '789 Đường QWE', '0908112233', 'customer2@example.com', 'Chuyển khoản', 'Chờ xác nhận', NULL, 'Giữ lạnh', 1, 'Chúc mừng sinh nhật!', 'Chín mềm', 'Pending', NULL, NULL, NULL),
(12, 2, '2023-12-03 09:00:00', 70000.00, '456 Đường XYZ', '0909876543', 'customer1@example.com', 'COD', 'Đã hủy', NULL, 'Giữ mát', 0, NULL, 'Chín vừa', 'Pending', NULL, NULL, NULL),
(13, 2, '2025-01-28 00:24:48', 63000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(14, 2, '2025-01-28 00:50:39', 90000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(15, 2, '2025-01-28 00:54:58', 63000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(16, 2, '2025-01-28 00:58:40', 13500.00, '123 NHS', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(17, 2, '2025-01-28 00:58:48', 0.00, '123 NHS', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(18, 2, '2025-01-28 00:58:58', 0.00, '123 NHS', '0393570534', 'admin@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(19, 1, '2025-02-01 00:50:52', 148000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(20, 1, '2025-02-07 04:27:07', 12000.00, 'dai hoc can tho', '0393570534', 'nchd3012@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(21, 2, '2025-02-07 05:38:11', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'cod', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(22, 2, '2025-02-07 05:47:16', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(23, 2, '2025-02-07 05:54:36', 100000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(24, 2, '2025-02-07 05:58:32', 200000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(25, 2, '2025-02-07 06:01:24', 120000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(26, 2, '2025-02-07 06:04:38', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'momoAtm', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(27, 2, '2025-02-07 06:20:34', 24000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(28, 2, '2025-02-07 06:24:27', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(29, 2, '2025-02-07 06:27:18', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(30, 2, '2025-02-07 06:40:55', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(31, 2, '2025-02-07 06:48:01', 24000.00, '123aa', '0911382268', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(32, 2, '2025-02-07 06:53:51', 24000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(33, 2, '2025-02-08 03:25:15', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(34, 2, '2025-02-08 03:30:35', 12000.00, '123 NHS', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(35, 2, '2025-02-08 03:33:06', 12000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(36, 2, '2025-02-08 03:41:14', 12000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(37, 2, '2025-02-08 03:44:52', 12000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Pending', NULL, NULL, NULL),
(38, 2, '2025-02-08 03:49:02', 12000.00, 'daihoccantho', '0393570534', 'admin@gmail.com', 'vnpay', 'Chờ xác nhận', NULL, NULL, 0, NULL, NULL, 'Completed', NULL, '14805545', '2025-02-07 21:50:31');

-- --------------------------------------------------------

-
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
(9, 'chôm chôm mỹ', 'hàng loại 1', 120000.00, 999, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/chomchom.jpg'),
(10, 'Nho thái', 'hàng loại 1', 12000.00, 1200, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/nho.jpg'),
(11, 'Táo đỏ ', 'hàng vip 1', 12000.00, 977, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/táo đỏ.jpg'),
(12, 'Bưởi ', 'trái cây tại vườn', 100000.00, 1996, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'uploads/buoi.jpg');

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



--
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
(1, 'trái cây tốt cho sức khỏe', '<p>với c&aacute;c tr&aacute;i c&acirc;y hiện tại bạn cần<em> qưkejqwejqwelqkds</em></p>\r\n', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQGipQAxJ2dhvToNPqHPUskAi1joPCzXM0BGQ&s', '2025-02-03 00:05:43', 1, 1, 7);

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
(4, 'customer2', '123', 'customer2@example.com', 'Trần Thị B', '789 Đường QWE', '0908112233', 'Customer', 'Active', 50, '2023-11-25 14:00:00');

-- --------------------------------------------------------

-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`CategoryID`);


--
-- Chỉ mục cho bảng `lienhe`
--
ALTER TABLE `lienhe`
  ADD PRIMARY KEY (`id`);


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
--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`ReviewID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `OrderID` (`OrderID`),
  ADD KEY `reviews_ibfk_2` (`ProductID`);

--
--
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
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
--
-- AUTO_INCREMENT cho bảng `lienhe`
--
ALTER TABLE `lienhe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
EMENT=4;

--
-- AUTO_INCREMENT cho bảng `orderdetails`
--
ALTER TABLE `orderdetails`
  MODIFY `OrderDetailID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `ReviewID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `tintuc`
--
ALTER TABLE `tintuc`
  MODIFY `id_tintuc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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

--EY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_3` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`);

--
--
-- Các ràng buộc cho bảng `tintuc`
--
ALTER TABLE `tintuc`
  ADD CONSTRAINT `tintuc_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `categories` (`CategoryID`);