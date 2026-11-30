# Ôn tập Bài 02: Cấu trúc điều khiển và hàm

## Câu 1. Khác nhau giữa `if-elseif-else`, `switch` và `match`? Khi nào dùng `match(true)`?
- `if-elseif-else` kiểm tra các biểu thức điều kiện phức tạp, linh hoạt với mọi toán tử so sánh và logic.
- `switch` so sánh lỏng lẻo (`==`) một biến với nhiều giá trị cố định, là câu lệnh (không trả về giá trị) và dễ trôi nhánh nếu thiếu `break`.
- `match` (PHP 8+) là biểu thức trả về giá trị trực tiếp, so sánh nghiêm ngặt (`===`), không cần `break` và bắt buộc bao quát mọi trường hợp.
- Dùng `match (true)` khi cần kiểm tra nhiều điều kiện so sánh theo khoảng (như xếp loại điểm) thay vì chỉ so sánh bằng với một giá trị cố định.

## Câu 2. Vì sao `if ($x = 10)` là lỗi thường gặp? Cách phòng tránh?
- Dấu `=` là toán tử gán chứ không phải so sánh (`==` hoặc `===`), nên lệnh này gán `10` vào `$x` và trả về `10` (ép kiểu thành `true`), khiến điều kiện luôn đúng và làm sai lệch giá trị gốc của `$x`.
- **Cách phòng tránh:** Luôn kiểm tra kỹ toán tử `===` khi viết điều kiện; viết theo kiểu Yoda (`if (10 === $x)`) để PHP báo lỗi cú pháp ngay nếu gõ nhầm thành `=`; hoặc bật công cụ kiểm tra tĩnh trên IDE.

## Câu 3. So sánh `for`, `while`, `do-while` và `foreach`. Mỗi loại dùng khi nào?
- `for`: Dùng khi biết trước chính xác số lần lặp (gồm khởi tạo biến đếm, điều kiện dừng và bước nhảy).
- `while`: Kiểm tra điều kiện trước rồi mới chạy thân vòng lặp (có thể không chạy lần nào); dùng khi chưa biết trước số lần lặp.
- `do-while`: Thực thi thân vòng lặp ít nhất 1 lần rồi mới kiểm tra điều kiện; dùng khi cần chạy trước (như nhập liệu) rồi mới xét lặp tiếp.
- `foreach`: Chuyên dùng để duyệt qua từng phần tử của mảng hoặc đối tượng mà không cần quản lý biến đếm thủ công.

## Câu 4. `break` và `continue` khác nhau thế nào? Cho ví dụ.
- `break` thoát ngay lập tức khỏi toàn bộ vòng lặp (hoặc khối `switch`) hiện tại, dừng hẳn các lượt lặp còn lại.
- `continue` chỉ bỏ qua phần mã còn lại của lượt lặp hiện tại và nhảy sang lượt lặp kế tiếp.
- **Ví dụ:** Trong vòng lặp từ `1` đến `5`, gặp `if ($i === 3) continue;` sẽ bỏ qua số `3` và in ra `1, 2, 4, 5`; còn dùng `break;` thì vòng lặp dừng hẳn tại `3` và chỉ in ra `1, 2`.

## Câu 5. Một hàm tốt có những đặc điểm gì? Vì sao cần khai báo kiểu tham số và kiểu trả về?
- **Đặc điểm:** Tên hàm rõ nghĩa (bắt đầu bằng động từ), chỉ làm một nhiệm vụ duy nhất, ngắn gọn, không phụ thuộc biến toàn cục và dễ tái sử dụng.
- **Lý do khai báo kiểu:** Giúp phát hiện sớm lỗi truyền sai kiểu dữ liệu ngay lúc chạy (đặc biệt khi bật `strict_types=1`), giúp code tự giải thích đầu vào/đầu ra và hỗ trợ IDE gợi ý chính xác.

## Câu 6. Phân biệt tham trị và tham chiếu. Khi nào dùng `&`?
- **Tham trị (mặc định):** PHP tạo một bản sao giá trị của biến truyền vào hàm; mọi thay đổi bên trong hàm không ảnh hưởng đến biến gốc bên ngoài.
- **Tham chiếu (`&`):** Truyền trực tiếp địa chỉ ô nhớ của biến gốc vào hàm; thay đổi tham số bên trong hàm sẽ làm thay đổi trực tiếp biến gốc bên ngoài.
- **Khi nào dùng `&`:** Chỉ dùng khi hàm thực sự cần cập nhật trực tiếp biến gốc (như hàm sắp xếp mảng `sort(&$arr)`) hoặc muốn tránh sao chép dữ liệu lớn.

## Câu 7. Phạm vi biến trong PHP: vì sao hàm không nhìn thấy biến bên ngoài? Cách truyền dữ liệu đúng?
- **Lý do:** PHP áp dụng phạm vi cục bộ (local scope) nghiêm ngặt — biến bên trong hàm tách biệt hoàn toàn với biến bên ngoài để tránh vô tình ghi đè dữ liệu lẫn nhau.
- **Cách truyền dữ liệu đúng:** Truyền giá trị bên ngoài vào qua **danh sách tham số** của hàm và nhận kết quả xử lý thông qua lệnh `return` (tránh lạm dụng từ khóa `global`).

## Câu 8. Biến `static` trong hàm có đặc điểm gì?
- Biến khai báo với từ khóa `static` bên trong hàm chỉ được khởi tạo **duy nhất một lần** ở lần gọi hàm đầu tiên.
- Khác với biến cục bộ thông thường bị hủy khi hàm kết thúc, biến `static` giữ nguyên giá trị qua các lần gọi hàm tiếp theo nhưng vẫn chỉ truy cập được bên trong hàm đó.

## Câu 9. Named arguments, tham số mặc định, variadic và arrow function dùng để làm gì?
- **Named arguments:** Truyền đối số theo tên tham số (ví dụ `dinhDangSo(so: 8.5, soLe: 1)`), giúp bỏ qua tham số tùy chọn ở giữa và làm rõ ý nghĩa từng giá trị.
- **Tham số mặc định:** Gán sẵn giá trị dự phòng cho tham số nếu nơi gọi không truyền đối số vào.
- **Variadic (`...$args`):** Gom số lượng đối số truyền vào không giới hạn thành một mảng duy nhất trong hàm.
- **Arrow function (`fn(...) => ...`):** Cú pháp viết gọn hàm ẩn danh một biểu thức, tự động kế thừa biến ở phạm vi cha mà không cần từ khóa `use`.

## Câu 10. Phân biệt `include`, `require`, `include_once`, `require_once`.
- `include`: Nạp file vào chạy; nếu thiếu file chỉ phát cảnh báo (`Warning`) và chương trình vẫn chạy tiếp.
- `require`: Nạp file bắt buộc; nếu thiếu file sẽ báo lỗi nghiêm trọng (`Fatal error`) và dừng toàn bộ chương trình ngay lập tức.
- `include_once` và `require_once`: Hoạt động giống hai lệnh trên nhưng PHP kiểm tra nếu file đã được nạp trước đó thì bỏ qua, giúp tránh lỗi khai báo trùng hàm hoặc trùng hằng số.