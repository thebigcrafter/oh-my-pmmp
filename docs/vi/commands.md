---
title: Lệnh
editLink: true
---

# Các lệnh

### `omp`

- Oh My PMMP cung cấp các lệnh `omp` để quản lý plugin trong danh mục bản phát hành lưu trữ của Poggit. Danh mục này chứa các bản phát hành từng được duyệt, không phải kho plugin được cập nhật trực tiếp.
- Để chạy lệnh phụ, người chơi cần quyền `oh-my-pmmp.cmds` cùng quyền tương ứng được liệt kê trong bảng.

#### Cách dùng

Người chơi chạy `/omp` sẽ mở giao diện duyệt plugin. Chạy lệnh này trong console sẽ hiển thị hướng dẫn sử dụng.

```bash
omp
```

#### Lệnh và quyền

| Quyền | Tên lệnh / bí danh | Mô tả |
|---|---|---|
| `oh-my-pmmp.version` | `version, v, -v, --version` | Hiển thị phiên bản Oh My PMMP và PHP. |
| `oh-my-pmmp.remove` | `remove, r, -r, --remove` | Gỡ plugin. |
| `oh-my-pmmp.install` | `install, i, -i, --install` | Cài plugin ở phiên bản chỉ định; bỏ trống để cài phiên bản mới nhất. |
| `oh-my-pmmp.update` | `update, ud, -ud, --update` | Làm mới dữ liệu trong bộ nhớ đệm. |
| `oh-my-pmmp.list` | `list, l, -l, --list` | Liệt kê plugin có trong kho lưu trữ. |
| `oh-my-pmmp.list` | `installed, il` | Liệt kê plugin đã cài và báo phiên bản mới hơn tương thích nếu có. |
| `oh-my-pmmp.show` | `show, s, -s, --show` | Xem thông tin plugin như tên, phiên bản, API được hỗ trợ và thư viện phụ thuộc. |
| `oh-my-pmmp.extract` | `extract, e, -e, --extract` | Giải nén plugin từ tệp Phar. |
| `oh-my-pmmp.enable` | `enable` | Bật plugin đang bị tắt. |
| `oh-my-pmmp.disable` | `disable` | Tắt plugin. |
| `oh-my-pmmp.upgrade` | `upgrade, u, -u, --upgrade` | Nâng cấp plugin lên phiên bản mới nhất tương thích. |
