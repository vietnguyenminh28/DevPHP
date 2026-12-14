# Ghi chú sau khi chuyển đổi sang OOP01

## 3 điều tốt hơn khi chuyển sang OOP
1. Dữ liệu được bảo vệ chặt chẽ nhờ `private` và `readonly`, ngăn chặn tình trạng gán điểm âm hoặc sửa nhầm thông tin từ bên ngoài.
2. Các công thức tính điểm, xếp loại và thống kê lớp được gom gọn vào đúng đối tượng sở hữu (`HocVien`, `XepLoai`, `LopHoc`) thay vì nằm rải rác ở nhiều file hàm.
3. Trang giao diện (`bang-diem.php`, `thong-ke.php`) ngắn gọn và dễ đọc hơn hẳn vì chỉ gọi phương thức của đối tượng để hiển thị.

## 1 điều còn băn khoăn
1. Khi dữ liệu lớn từ cơ sở dữ liệu, việc nạp toàn bộ học viên lên thành đối tượng `LopHoc` rồi mới lọc và thống kê trên PHP có thể tốn bộ nhớ hơn so với dùng trực tiếp `COUNT`, `AVG`, `GROUP BY` của SQL.