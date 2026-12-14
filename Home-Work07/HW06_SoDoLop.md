# Sơ đồ lớp dự án QLTT (Lesson07)

## Chú thích ký hiệu quan hệ
- **Kế thừa (`<|--`)**: Nét liền, mũi tên tam giác rỗng chỉ từ lớp con về lớp cha (`HocVien`, `GiangVien` kế thừa `NguoiDung`; các `Phi*` kế thừa `ChinhSachPhiGiam`).
- **Cài đặt interface (`<|..`)**: Nét đứt, mũi tên tam giác rỗng chỉ từ lớp về interface (`NguoiDung` cài đặt `Stringable`; `ChinhSachPhiGiam` cài đặt `TinhPhi`; `DanhSachHocVien` cài đặt `Countable`, `IteratorAggregate`).
- **Dùng trait (`..>` kèm nhãn `«use trait»`)**: Nét đứt từ lớp dùng trait tới `«trait» CoDauThoiGian`.
- **Kết tập / Hợp thành (`o--` / `*--`)**:
  - `DanhSachHocVien o-- HocVien`: Kết tập (aggregation) — danh sách chứa tập hợp đối tượng `HocVien` được truyền vào từ bên ngoài.
  - `LopHoc *-- DanhSachHocVien`: Hợp thành (composition) — `LopHoc` tự khởi tạo và sở hữu `DanhSachHocVien` nội bộ.
  - `PhiHocBong o-- HocVien`: Kết tập — `PhiHocBong` nhận một `HocVien` để tính tỷ lệ giảm học phí.

## Sơ đồ lớp (Mermaid)

```mermaid
classDiagram
    direction TB

    class Stringable {
        <<interface>>
        +__toString() string
    }

    class NguoiDung {
        <<abstract>>
        #TIEN_TO : string
        +id : int
        +hoTen : string
        +email : ?string
        +namSinh : int
        +vaiTro()* string
        +tuoi(?int namHienTai) int
        +maDinhDanh() string
        +laNguoiLon(?int namHienTai) bool
        +gioiThieu() string
        +__toString() string
    }

    class CoDauThoiGian {
        <<trait>>
        -taoLuc : ?DateTimeImmutable
        -capNhatLuc : ?DateTimeImmutable
        #danhDauTao(?DateTimeImmutable luc) void
        #chamCapNhat(?DateTimeImmutable luc) void
        +taoLuc() ?DateTimeImmutable
        +capNhatLuc() ?DateTimeImmutable
        +daSuaSauKhiTao() bool
    }

    class HocVien {
        #TIEN_TO : string
        +lop : string
        +anh : ?string
        -thucHanh : float
        -quaTrinh : float
        +vaiTro() string
        +maHocVien() string
        +capNhatDiem(float thucHanh, float quaTrinh) void
        +tongKet() float
        +xepLoai() XepLoai
        +daDat() bool
    }

    class GiangVien {
        #TIEN_TO : string
        +chuyenMon : string
        +luongGio : int
        -soGioDay : int
        +vaiTro() string
        +ghiNhanGioDay(int soGio) void
        +soGioDay() int
        +thuLao() int
        +gioiThieu() string
    }

    class XepLoai {
        <<enumeration>>
        Gioi
        Kha
        TrungBinh
        ChuaDat
        +tuDiem(float diem) XepLoai
        +laDat() bool
    }

    class Countable {
        <<interface>>
        +count() int
    }

    class IteratorAggregate {
        <<interface>>
        +getIterator() Traversable
    }

    class DanhSachHocVien {
        -ds : list~HocVien~
        +them(HocVien hv) void
        +tim(int id) ?HocVien
        +count() int
        +getIterator() Generator
        +loc(callable dieuKien) DanhSachHocVien
        +sapXep(callable soSanh) DanhSachHocVien
        +toArray() list~HocVien~
    }

    class LopHoc {
        +ma : string
        -siSoToiDa : int
        -dsHocVien : DanhSachHocVien
        +themHocVien(HocVien hv) void
        +siSo() int
        +conCho() bool
        +hocVien() DanhSachHocVien
        +diemTrungBinh() float
        +thongKeXepLoai() array
    }

    class TinhPhi {
        <<interface>>
        +ten() string
        +hocPhiPhaiDong(KhoaHoc khoaHoc) int
    }

    class ChinhSachPhiGiam {
        <<abstract>>
        #tyLeGiam(KhoaHoc khoaHoc)* float
        +hocPhiPhaiDong(KhoaHoc khoaHoc) int
        +__toString() string
    }

    class PhiNiemYet {
        +ten() string
        #tyLeGiam(KhoaHoc khoaHoc) float
    }

    class PhiDangKySom {
        +ten() string
        #tyLeGiam(KhoaHoc khoaHoc) float
    }

    class PhiHocVienCu {
        +ten() string
        #tyLeGiam(KhoaHoc khoaHoc) float
    }

    class PhiNhom {
        -soNguoi : int
        +ten() string
        #tyLeGiam(KhoaHoc khoaHoc) float
    }

    class PhiHocBong {
        -hocVien : HocVien
        +ten() string
        #tyLeGiam(KhoaHoc khoaHoc) float
    }

    class KhoaHoc {
        +PHI_TAI_LIEU : int
        +ma : string
        +ten : string
        +soGio : int
        +hocPhi : int
        +tongPhaiDongTheo(TinhPhi chinhSach) int
    }

    %% 1. Cài đặt interface
    Stringable <|.. NguoiDung : cài đặt
    Countable <|.. DanhSachHocVien : cài đặt
    IteratorAggregate <|.. DanhSachHocVien : cài đặt
    TinhPhi <|.. ChinhSachPhiGiam : cài đặt

    %% 2. Kế thừa
    NguoiDung <|-- HocVien : kế thừa
    NguoiDung <|-- GiangVien : kế thừa
    ChinhSachPhiGiam <|-- PhiNiemYet : kế thừa
    ChinhSachPhiGiam <|-- PhiDangKySom : kế thừa
    ChinhSachPhiGiam <|-- PhiHocVienCu : kế thừa
    ChinhSachPhiGiam <|-- PhiNhom : kế thừa
    ChinhSachPhiGiam <|-- PhiHocBong : kế thừa

    %% 3. Dùng trait
    HocVien ..> CoDauThoiGian : «use trait»
    GiangVien ..> CoDauThoiGian : «use trait»

    %% 4. Kết tập / Hợp thành & Phụ thuộc
    DanhSachHocVien "1" o-- "0..*" HocVien : kết tập
    LopHoc "1" *-- "1" DanhSachHocVien : hợp thành
    PhiHocBong "1" o-- "1" HocVien : kết tập
    HocVien ..> XepLoai : sử dụng
    PhiHocBong ..> XepLoai : xét mức giảm
    KhoaHoc ..> TinhPhi : tính học phí
```
