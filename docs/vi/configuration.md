---
title: Cấu hình
editLink: true
---

## Tự động cập nhật
Tự động tải bản Oh My PMMP mới từ Poggit Archive khi có bản phát hành. Tùy chọn này chỉ tự cập nhật khi Oh My PMMP được cài dưới dạng tệp `.phar`; nếu cài từ thư mục mã nguồn, plugin sẽ tiếp tục hiện thông báo cập nhật thủ công. Bản cập nhật có hiệu lực sau khi khởi động lại máy chủ. Tùy chọn này mặc định bị tắt.
```yaml
autoUpdate: false
```

## Ngôn ngữ
Chọn ngôn ngữ hiển thị của Oh My PMMP. Đặt thành `vi_VN` để dùng tiếng Việt hoặc `en_US` để dùng tiếng Anh. Khởi động lại máy chủ sau khi đổi cấu hình.
```yaml
language: vi_VN
```

## Số plugin mỗi trang
Giới hạn số plugin hiển thị trên mỗi trang của các lệnh `list`.
```yaml
pluginsPerPage: 10
```

## Bỏ qua plugin không tương thích
Plugin có phiên bản API không tương thích với máy chủ sẽ không được lưu vào bộ nhớ đệm. Tùy chọn này giúp tiết kiệm RAM.
```yaml
skipIncompatiblePlugins: true # Bỏ qua plugin có API không tương thích khi lưu bộ nhớ đệm
```
