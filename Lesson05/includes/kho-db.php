<?php

declare(strict_types=1);

require_once __DIR__ . '/csdl.php';

const SQL_COT_HOC_VIEN = 'id, ho_ten AS hoTen, email, sdt, nam_sinh AS namSinh, lop_ma AS lop, thuc_hanh AS thucHanh, qua_trinh AS quaTrinh, anh';

function chuanHoaDongHocVien(array $dong): array
{
    $dong['id'] = (int) $dong['id'];
    $dong['namSinh'] = (int) $dong['namSinh'];
    $dong['thucHanh'] = (float) $dong['thucHanh'];
    $dong['quaTrinh'] = (float) $dong['quaTrinh'];
    return $dong;
}

function layDanhSachKhoaHoc(): array
{
    $dong = ketNoi()->query('SELECT ma, ten, so_gio AS soGio, hoc_phi AS hocPhi FROM khoa_hoc ORDER BY so_gio DESC')->fetchAll();
    return array_map(static fn(array $k): array => [
        'ma' => $k['ma'],
        'ten' => $k['ten'],
        'soGio' => (int) $k['soGio'],
        'hocPhi' => (int) $k['hocPhi'],
    ], $dong);
}

function layKhoaHocTheoMa(string $ma): ?array
{
    $st = ketNoi()->prepare('SELECT ma, ten, so_gio AS soGio, hoc_phi AS hocPhi FROM khoa_hoc WHERE ma = :ma');
    $st->execute([':ma' => $ma]);
    $k = $st->fetch();
    return $k === false ? null : [
        'ma' => $k['ma'],
        'ten' => $k['ten'],
        'soGio' => (int) $k['soGio'],
        'hocPhi' => (int) $k['hocPhi'],
    ];
}

function layDanhSachLop(): array
{
    return ketNoi()->query('SELECT ma FROM lop_hoc ORDER BY ma')->fetchAll(PDO::FETCH_COLUMN);
}

function layDanhSachHocVien(): array
{
    $dong = ketNoi()->query('SELECT ' . SQL_COT_HOC_VIEN . ' FROM hoc_vien ORDER BY id')->fetchAll();
    return array_map('chuanHoaDongHocVien', $dong);
}

function layTatCaHocVien(): array
{
    return layDanhSachHocVien();
}

function layHocVienTheoId(int $id): ?array
{
    $st = ketNoi()->prepare('SELECT ' . SQL_COT_HOC_VIEN . ' FROM hoc_vien WHERE id = :id');
    $st->execute([':id' => $id]);
    $dong = $st->fetch();
    return $dong === false ? null : chuanHoaDongHocVien($dong);
}

/** Thêm học viên mới, trả về id vừa tạo. */
function themHocVien(array $dl, ?string $anh = null): int
{
    $st = ketNoi()->prepare(
        'INSERT INTO hoc_vien (ho_ten, email, sdt, nam_sinh, lop_ma, anh)
         VALUES (:hoTen, :email, :sdt, :namSinh, :lop, :anh)'
    );
    $st->execute([
        ':hoTen'   => $dl['hoTen'],
        ':email'   => $dl['email'],
        ':sdt'     => $dl['sdt'],
        ':namSinh' => $dl['namSinh'],
        ':lop'     => $dl['lop'],
        ':anh'     => $anh,
    ]);
    return (int) ketNoi()->lastInsertId();
}

/** Cập nhật thông tin học viên; trả về true nếu có dòng thật sự thay đổi. */
function suaHocVien(int $id, array $dl): bool
{
    $st = ketNoi()->prepare(
        'UPDATE hoc_vien SET ho_ten = :hoTen, email = :email, sdt = :sdt, nam_sinh = :namSinh, lop_ma = :lop WHERE id = :id'
    );
    $st->execute([
        ':hoTen'   => $dl['hoTen'],
        ':email'   => $dl['email'],
        ':sdt'     => $dl['sdt'],
        ':namSinh' => $dl['namSinh'],
        ':lop'     => $dl['lop'],
        ':id'      => $id,
    ]);
    return $st->rowCount() > 0;
}

function xoaHocVien(int $id): bool
{
    $st = ketNoi()->prepare('DELETE FROM hoc_vien WHERE id = :id');
    $st->execute([':id' => $id]);
    return $st->rowCount() > 0;
}

/** Kiểm tra tài khoản từ bảng tai_khoan; đúng trả về thông tin (không kèm hash), sai trả về null. */
function xacThucTaiKhoan(string $tenDangNhap, string $matKhau): ?array
{
    $st = ketNoi()->prepare('SELECT ten_dang_nhap, mat_khau_hash, ho_ten, vai_tro FROM tai_khoan WHERE ten_dang_nhap = :u');
    $st->execute([':u' => $tenDangNhap]);
    $tk = $st->fetch();
    if ($tk === false) {
        password_verify($matKhau, '$2y$12$invalidinvalidinvalidinvalidinvalidinvalidinvalidinvalid.'); // làm chậm đều
        return null;
    }
    if (!password_verify($matKhau, $tk['mat_khau_hash'])) {
        return null;
    }
    if (password_needs_rehash($tk['mat_khau_hash'], PASSWORD_DEFAULT)) { // nâng cấp hash cũ khi đăng nhập
        $cn = ketNoi()->prepare('UPDATE tai_khoan SET mat_khau_hash = :h WHERE ten_dang_nhap = :u');
        $cn->execute([':h' => password_hash($matKhau, PASSWORD_DEFAULT), ':u' => $tenDangNhap]);
    }
    return ['tenDangNhap' => $tk['ten_dang_nhap'], 'hoTen' => $tk['ho_ten'], 'vaiTro' => $tk['vai_tro']];
}

/** Điều kiện WHERE dùng chung cho tìm kiếm và đếm: trả về [chuỗi WHERE, mảng tham số]. */
function dieuKienTimHocVien(string $tuKhoa, string $lop): array
{
    $dk = [];
    $tham = [];
    if ($tuKhoa !== '') {
        // Escape ký tự đại diện của LIKE để người dùng gõ % hoặc _ vẫn được hiểu là chữ thường
        $tham[':q'] = '%' . addcslashes($tuKhoa, '%_\\') . '%';
        $dk[] = 'ho_ten LIKE :q';
    }
    if ($lop !== '') {
        $tham[':lop'] = $lop;
        $dk[] = 'lop_ma = :lop';
    }
    return [$dk === [] ? '' : ' WHERE ' . implode(' AND ', $dk), $tham];
}

function demHocVien(string $tuKhoa = '', string $lop = ''): int
{
    [$where, $tham] = dieuKienTimHocVien($tuKhoa, $lop);
    $st = ketNoi()->prepare('SELECT COUNT(*) FROM hoc_vien' . $where);
    $st->execute($tham);
    return (int) $st->fetchColumn();
}

/** Tìm kiếm có lọc, sắp xếp, phân trang. Tên cột ORDER BY không là tham số được nên chỉ chọn từ danh sách cho phép. */
function timHocVien(string $tuKhoa, string $lop, string $sapXep, int $trang, int $moiTrang): array
{
    $orderBy = match ($sapXep) {
        'ten' => 'ho_ten ASC',
        'moi' => 'id DESC',
        default => '(thuc_hanh + qua_trinh) DESC, id ASC',
    };
    [$where, $tham] = dieuKienTimHocVien($tuKhoa, $lop);
    $sql = 'SELECT ' . SQL_COT_HOC_VIEN . ' FROM hoc_vien' . $where . " ORDER BY {$orderBy} LIMIT :gioiHan OFFSET :batDau";
    $st = ketNoi()->prepare($sql);
    foreach ($tham as $k => $v) {
        $st->bindValue($k, $v);
    }
    $st->bindValue(':gioiHan', $moiTrang, PDO::PARAM_INT); // LIMIT/OFFSET phải là số nguyên
    $st->bindValue(':batDau', max(0, ($trang - 1) * $moiTrang), PDO::PARAM_INT);
    $st->execute();
    return array_map('chuanHoaDongHocVien', $st->fetchAll());
}

/** Ghi một dòng nhật ký hoạt động. */
function ghiNhatKy(string $hanhDong, string $noiDung): void
{
    $st = ketNoi()->prepare('INSERT INTO nhat_ky (hanh_dong, noi_dung) VALUES (:hd, :nd)');
    $st->execute([':hd' => $hanhDong, ':nd' => $noiDung]);
}

/** Chuyển lớp và ghi nhật ký trong MỘT transaction: hoặc cả hai thành công, hoặc không gì được giữ lại. */
function chuyenLop(int $idHocVien, string $lopMoi): void
{
    $pdo = ketNoi();
    $pdo->beginTransaction();
    try {
        $hv = layHocVienTheoId($idHocVien);
        if ($hv === null) {
            throw new RuntimeException("Không có học viên #{$idHocVien}.");
        }
        $st = $pdo->prepare('UPDATE hoc_vien SET lop_ma = :lop WHERE id = :id');
        $st->execute([':lop' => $lopMoi, ':id' => $idHocVien]); // vi phạm khóa ngoại nếu lớp không tồn tại
        ghiNhatKy('chuyen_lop', "HV #{$idHocVien}: {$hv['lop']} -> {$lopMoi}");
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e instanceof RuntimeException ? $e : new RuntimeException('Không chuyển được lớp: ' . $e->getMessage(), 0, $e);
    }
}