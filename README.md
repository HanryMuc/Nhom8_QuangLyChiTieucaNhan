# Personal Finance Tracker – Quản lý tài chính cá nhân

Đồ án môn học – **Nhóm 8**

| Thành viên |
|---|
| Nguyễn Kiến Quốc |
| Lý Đức Trí |
| Đinh Quốc Nam |
| Mai Nguyễn Bảo Nhật |

Ứng dụng web giúp ghi chép thu – chi, quản lý nhiều ví, đặt ngân sách có cảnh báo, xem báo cáo biểu đồ, chuyển/nhận tiền
giữa người dùng bằng mã QR và nhận giao dịch tự động từ tài khoản ngân hàng. Chạy trên **máy tính** (trình duyệt), viết bằng
**PHP thuần theo mô hình MVC**, cơ sở dữ liệu **MySQL**, giao diện **Bootstrap 5**.

---

## Mục lục
1. [Chức năng](#1-chức-năng)
2. [Công nghệ](#2-công-nghệ)
3. [Yêu cầu hệ thống](#3-yêu-cầu-hệ-thống)
4. [Cài đặt từng bước (WampServer)](#4-cài-đặt-từng-bước-wampserver)
5. [Cấu hình `config/config.php`](#5-cấu-hình-configconfigphp)
6. [Chạy dự án và tài khoản đăng nhập](#6-chạy-dự-án-và-tài-khoản-đăng-nhập)
7. [Cấu hình các tính năng nâng cao](#7-cấu-hình-các-tính-năng-nâng-cao)
8. [Cấu trúc thư mục](#8-cấu-trúc-thư-mục)
9. [Cơ sở dữ liệu và các file migration](#9-cơ-sở-dữ-liệu-và-các-file-migration)
10. [Xử lý lỗi thường gặp](#10-xử-lý-lỗi-thường-gặp)
11. [Bảo mật](#11-bảo-mật)
12. [Kiểm thử](#12-kiểm-thử)
13. [Trước khi nộp bài](#13-trước-khi-nộp-bài)
14. [Hạn chế đã biết](#14-hạn-chế-đã-biết)

---

## 1. Chức năng

| Nhóm | Chức năng | Trang |
|---|---|---|
| Tài khoản | Đăng ký, đăng nhập, đăng xuất, đổi họ tên, đổi mật khẩu; khóa đăng nhập 5 phút khi sai mật khẩu 5 lần | `auth/`, `settings/` |
| Ví | Nhiều ví (tiền mặt, ngân hàng, ví điện tử), số dư ban đầu, tổng số dư | `wallets/` |
| Danh mục | Danh mục thu / chi tự tạo, chọn biểu tượng và màu | `categories/` |
| Giao dịch | Thêm / sửa / xóa; tự cộng trừ số dư ví (trong một DB transaction); ảnh hóa đơn; tìm kiếm, lọc theo ngày, danh mục, ví, loại; phân trang | `transactions/` |
| Thêm nhanh | Nút **(+)** nổi mở khung thêm giao dịch ở mọi trang | mọi trang |
| Ngân sách | Hạn mức theo tháng cho từng danh mục hoặc tổng chi tiêu; thanh tiến độ xanh / cam / đỏ; cảnh báo ở mốc 80 % và 100 % | `budgets/` |
| Thông báo | Danh sách, đánh dấu đã đọc, số chưa đọc trên menu | `notifications/` |
| Tổng quan | Số dư, thu chi tháng này, ngân sách, biểu đồ chi tiêu theo danh mục, 5 giao dịch gần nhất | `index.php` |
| Báo cáo | Chọn kỳ, biểu đồ tròn và cột; xuất **Excel** và **PDF** | `reports/` |
| Chuyển / nhận tiền | Số tài khoản 10 số, mã QR nhận tiền, xác nhận 2 bước, lịch sử | `transfers/` |
| Liên kết ngân hàng | Nhận giao dịch tự động từ tài khoản ngân hàng qua webhook **SePay**, đặt ngân hàng chính | `banks/`, `webhooks/` |
| Quản trị | Admin xem danh sách người dùng, **khóa / mở khóa** kèm lý do | `admin/` |
| Giao diện | Sáng / tối / theo hệ thống | menu Cài đặt |

## 2. Công nghệ

- **Ngôn ngữ / kiến trúc:** PHP 8.1+, MVC tự viết (`core/`, `models/`, `controllers/`, `views/`)
- **Cơ sở dữ liệu:** MySQL 8 (hoặc MariaDB 10.4+), truy cập bằng PDO + prepared statements
- **Giao diện:** Bootstrap 5.3, Bootstrap Icons, Chart.js (nạp từ CDN), qrcodejs (nạp từ CDN)
- **Thư viện PHP (Composer):** `phpoffice/phpspreadsheet` (xuất Excel), `dompdf/dompdf` (xuất PDF)
- **Môi trường chạy khuyến nghị:** WampServer 64-bit trên Windows

## 3. Yêu cầu hệ thống

| Thành phần | Yêu cầu |
|---|---|
| Hệ điều hành | Windows 10 / 11 (64-bit) |
| WampServer | Bản 3.3 trở lên, **PHP 8.1 trở lên**, Apache 2.4, MySQL 8.0 |
| Extension PHP | `pdo_mysql`, `mbstring`, `gd`, `zip`, `fileinfo`, `openssl` |
| Composer | 2.x (cài bằng Composer-Setup.exe) |
| Trình duyệt | Chrome / Edge / Firefox bản mới |
| Mạng Internet | **Cần** khi chạy `composer install` và khi mở web (Bootstrap, Chart.js, QR nạp từ CDN) |

> Lý do cần PHP ≥ 8.1: mã nguồn dùng kiểu trả về `never` và một số hàm của PHP 8.

---

## 4. Cài đặt từng bước (WampServer)

### Bước 1. Cài WampServer
1. Tải WampServer 64-bit từ trang chính thức (wampserver.com). Cài **Microsoft Visual C++ Redistributable** (các bản VC9 → VC17) nếu trình cài đặt yêu cầu.
2. Cài vào thư mục mặc định `C:\wamp64\`.
3. Mở **WampServer**. Biểu tượng ở khay hệ thống (góc phải thanh tác vụ) phải chuyển sang **màu xanh lá**
   (xanh = Apache và MySQL đang chạy; cam = chỉ một dịch vụ chạy; đỏ = chưa chạy dịch vụ nào).
4. Mở trình duyệt vào `http://localhost/`: thấy trang chủ Wamp là Apache đã chạy.

### Bước 2. Chọn phiên bản PHP 8.1 trở lên
1. Bấm **chuột trái** vào biểu tượng Wamp → **PHP** → **Version**.
2. Chọn bản từ **8.1** trở lên (ví dụ `8.1.33`, `8.2.x`, `8.3.x`). Wamp sẽ tự khởi động lại dịch vụ.

### Bước 3. Bật các extension PHP
Bấm chuột trái vào biểu tượng Wamp → **PHP** → **PHP extensions**, rồi tick vào (nếu chưa có dấu tick):
`pdo_mysql`, `mbstring`, `gd`, `zip`, `fileinfo`, `openssl`.
Mỗi lần tick Wamp tự khởi động lại Apache.

### Bước 4. Tăng giới hạn upload ảnh hóa đơn
1. Biểu tượng Wamp → **PHP** → **php.ini** (mở bằng Notepad).
2. Tìm và sửa hai dòng:
   ```ini
   upload_max_filesize = 5M
   post_max_size = 8M
   ```
3. Lưu file, rồi biểu tượng Wamp → **Restart All Services**.

### Bước 5. Đặt mã nguồn vào thư mục web
1. Giải nén dự án vào:
   ```
   C:\wamp64\www\finance-tracker\
   ```
   Bên trong phải thấy trực tiếp `index.php`, `config\`, `controllers\`… (không bị lồng thêm một thư mục `finance-tracker` nữa).
2. Tên thư mục `finance-tracker` phải khớp với `BASE_URL` trong `config/config.php` (xem [mục 5](#5-cấu-hình-configconfigphp)).

### Bước 6. Tạo cơ sở dữ liệu
1. Mở phpMyAdmin: `http://localhost/phpmyadmin/` (tài khoản `root`, mật khẩu để trống – mặc định của Wamp).
2. Chọn tab **Nhập** (Import) → chọn file **`personal_finance_tracker.sql`** → bấm **Thực hiện**.
3. File này tự tạo database **`personal_finance`** cùng **8 bảng**:
   `users`, `wallets`, `categories`, `transactions`, `budgets`, `notifications`, `bank_links`, `transfers`.
4. Kiểm tra cột bên trái có database `personal_finance` với đủ 8 bảng.

> ⚠️ File SQL này **xóa và tạo lại** toàn bộ bảng. Chỉ dùng cho lần cài đầu hoặc khi muốn làm sạch dữ liệu.
> Nếu bạn đã có database với tên khác (ví dụ `personal_finance_tracker`), hãy import vào đúng database đó rồi sửa `DB_NAME` trong `config.php`.

### Bước 7. Cấu hình kết nối
Mở `config/config.php` và kiểm tra các dòng (chi tiết ở [mục 5](#5-cấu-hình-configconfigphp)):
```php
define('BASE_URL', '/finance-tracker');
define('DB_NAME', 'personal_finance');   // phải trùng tên database ở bước 6
define('DB_USER', 'root');
define('DB_PASS', '');                    // Wamp mặc định không có mật khẩu
```

### Bước 8. Cài thư viện bằng Composer
Thư viện xuất Excel/PDF **không** đi kèm mã nguồn, cần cài một lần.

1. Cài Composer: tải **Composer-Setup.exe** tại `getcomposer.org/download`.
   - Chọn *Install for all users*.
   - Ở bước chọn PHP, chọn `php.exe` của Wamp, **bản ≥ 8.1** (ví dụ `C:\wamp64\bin\php\php8.1.33\php.exe`) và **tick "Add this PHP to your path"**.
   - Proxy để trống. Cài xong **đóng cmd cũ, mở cmd mới**.
2. Mở cmd và chạy:
   ```bat
   cd /d C:\wamp64\www\finance-tracker
   composer install
   ```
3. Chờ tải xong: thư mục `vendor\` xuất hiện trong dự án.

> Nếu Composer báo thiếu extension (`zip`, `gd`, `mbstring`…), bật chúng như Bước 3 rồi chạy lại. Lệnh `composer` dùng PHP của dòng lệnh
> (kiểm tra bằng `php -v`); đảm bảo đó là bản ≥ 8.1.

### Bước 9. Kiểm tra môi trường
Mở `http://localhost/finance-tracker/setup_check.php`. Tất cả các dòng phải có dấu ✅:
PHP ≥ 8.1, các extension, kết nối MySQL, thư mục `public/uploads` ghi được, `vendor/` đã cài.
Dòng nào ❌ thì xem [mục 10](#10-xử-lý-lỗi-thường-gặp).

### Bước 10. Tạo dữ liệu mẫu (tuỳ chọn)
Mở `http://localhost/finance-tracker/tools/seed_demo.php` **một lần**. Script tạo 3 tài khoản mẫu, 3 ví, danh mục,
khoảng 100 giao dịch trong 3 tháng gần nhất và 3 ngân sách (xem [mục 6](#6-chạy-dự-án-và-tài-khoản-đăng-nhập)).
Script chỉ chạy khi `APP_DEBUG = true` và **dừng nếu `demo@example.com` đã tồn tại**.

---

## 5. Cấu hình `config/config.php`

| Hằng số | Mặc định | Ý nghĩa / khi nào cần sửa |
|---|---|---|
| `BASE_URL` | `/finance-tracker` | Đường dẫn của web trên localhost, **không có dấu `/` ở cuối**. Đổi tên thư mục thì sửa theo. Để web ở gốc (`http://localhost/`) thì đặt `''` |
| `DB_HOST` | `localhost` | Máy chủ MySQL |
| `DB_NAME` | `personal_finance` | **Tên database**, phải trùng với database đã import |
| `DB_USER` / `DB_PASS` | `root` / *(trống)* | Tài khoản MySQL. Wamp mặc định không có mật khẩu |
| `DB_CHARSET` | `utf8mb4` | Giữ nguyên để lưu được tiếng Việt có dấu |
| `UPLOAD_DIR` | `public/uploads/` | Nơi lưu ảnh hóa đơn |
| `MAX_UPLOAD_SIZE` | 5 MB | Dung lượng ảnh tối đa (còn bị giới hạn bởi `upload_max_filesize` trong `php.ini`) |
| `BUDGET_WARN_1` / `BUDGET_WARN_2` | `80` / `100` | Hai mốc % để cảnh báo ngân sách |
| `PER_PAGE` | `20` | Số dòng mỗi trang ở danh sách giao dịch |
| `PUBLIC_BASE_URL` | *(trống)* | Địa chỉ **công khai (HTTPS)** để SePay gọi webhook và để tạo mã QR cho điện thoại, xem [mục 7](#7-cấu-hình-các-tính-năng-nâng-cao) |
| `APP_DEBUG` | `true` | `true`: hiện chi tiết lỗi (khi làm bài, kiểm thử). **`false` khi nộp / chạy thật** |

Múi giờ được đặt cố định là `Asia/Ho_Chi_Minh`.

---

## 6. Chạy dự án và tài khoản đăng nhập

1. Bật WampServer, đợi biểu tượng **xanh lá**.
2. Mở trình duyệt: **`http://localhost/finance-tracker/`**.
3. Chưa đăng nhập sẽ được chuyển đến trang đăng nhập.

### Tài khoản
Khi chạy `tools/seed_demo.php`, hệ thống có sẵn:

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Người dùng demo (có dữ liệu mẫu) | `demo@example.com` | `12345678` |
| Người dùng demo thứ hai (thử chuyển tiền) | `demo2@example.com` | `12345678` |
| Quản trị viên | `admin@example.com` | `admin12345` |

Hoặc tự **Đăng ký** tài khoản mới (mật khẩu từ 8 ký tự). Đăng ký xong tự có ví "Tiền mặt" và một số tài khoản 10 số.

### Tạo / cấp quyền quản trị viên bằng SQL
Không có cách tự nâng quyền trên giao diện. Dùng một trong hai cách (chạy trong tab **SQL** của phpMyAdmin, đã chọn đúng database):

- Cấp quyền cho tài khoản đã đăng ký (đổi email cho đúng):
  ```sql
  UPDATE users SET role = 'admin' WHERE email = 'email-cua-ban@example.com';
  ```
- Hoặc dán `migrations/create_admin.sql` để tạo mới `admin@example.com` / `admin12345`.

Sau khi đổi quyền, **đăng xuất rồi đăng nhập lại**; menu sẽ có mục **Quản trị**.

---

## 7. Cấu hình các tính năng nâng cao

### 7.1. Xuất Excel / PDF
Cần đã chạy `composer install` (Bước 8). Vào **Báo cáo → Xuất Excel / Xuất PDF**.
PDF dùng font DejaVu có sẵn trong Dompdf nên hiển thị đủ dấu tiếng Việt; PDF giới hạn 1.000 giao dịch đầu của kỳ.

### 7.2. Quét mã QR nhận tiền bằng điện thoại
Mã QR chứa đường link tới trang chuyển tiền. Điện thoại **không** mở được `localhost` của máy tính, nên:
1. Điện thoại và máy tính dùng **cùng mạng Wi-Fi**.
2. Lấy IP của máy: mở cmd, gõ `ipconfig`, xem dòng **IPv4 Address** (ví dụ `192.168.1.10`).
3. Trên máy tính, mở web bằng IP đó: `http://192.168.1.10/finance-tracker/` rồi vào **Chuyển tiền → Nhận tiền (QR)**.
4. Cho phép máy khác truy cập Wamp: biểu tượng Wamp → **Put Online**; và cho phép Apache qua tường lửa Windows (cổng 80) nếu được hỏi.
5. Quét QR bằng camera điện thoại, đăng nhập, form chuyển tiền sẽ được điền sẵn.

Nếu dùng ngrok (mục 7.3) thì đặt `PUBLIC_BASE_URL` và QR sẽ dùng địa chỉ đó.

### 7.3. Liên kết ngân hàng tự động qua SePay
Ứng dụng nhận giao dịch qua **webhook** của SePay. Mỗi liên kết có **URL webhook** và **API Key** riêng (xem trong **Cài đặt → Liên kết ngân hàng → "Cấu hình webhook"**).

1. Đăng ký tài khoản tại `my.sepay.vn` và liên kết tài khoản ngân hàng thật trong SePay (do SePay / ngân hàng thực hiện). Có môi trường thử nghiệm tại `my.dev.sepay.vn`.
2. Máy local **không nhận được webhook từ internet**. Cài [ngrok](https://ngrok.com) và chạy:
   ```bat
   ngrok http 80
   ```
   rồi sao chép địa chỉ HTTPS nhận được vào `config/config.php`:
   ```php
   define('PUBLIC_BASE_URL', 'https://abcd-1234.ngrok-free.app/finance-tracker');
   ```
3. Trong SePay: **WebHooks → Thêm webhooks**, dán **URL webhook**, chọn kiểu chứng thực **API Key** và dán API Key của liên kết.
4. Từ đó mỗi giao dịch trên tài khoản sẽ tự vào ứng dụng: tiền vào là **thu**, tiền ra là **chi**, danh mục "Chưa phân loại" (bạn sửa lại sau). Giao dịch gửi trùng chỉ được ghi một lần.

**Thử mà không cần SePay:** trong mục "Cấu hình webhook" có nút **Gửi giao dịch thử** (giả lập) và một lệnh `curl` mẫu chạy qua đúng đường nhập tự động.

### 7.4. Khóa / mở khóa người dùng (admin)
Menu **Quản trị**: bấm **Khóa**, nhập lý do (5–255 ký tự). Người bị khóa bị đăng xuất, không đăng nhập được, thấy lý do khi nhập đúng
mật khẩu và không nhận được tiền chuyển đến. Dữ liệu được giữ nguyên; bấm **Mở khóa** để khôi phục. Không khóa được chính mình hoặc admin khác.

---

## 8. Cấu trúc thư mục

```
finance-tracker/
├── index.php                  Trang Tổng quan (dashboard)
├── setup_check.php            Kiểm tra môi trường (xóa trước khi nộp)
├── composer.json              Khai báo thư viện PHP
├── personal_finance_tracker.sql   Tạo database + 8 bảng
├── README.md
│
├── config/config.php          Cấu hình (DB, đường dẫn, debug…)
├── core/                      bootstrap, helpers, Database (PDO), Model/Controller cơ sở,
│                              BankImporter, TransferException
├── models/                    Truy vấn CSDL: User, Wallet, Category, Transaction, Budget,
│                              Notification, BankLink, Transfer
├── controllers/               Xử lý nghiệp vụ cho từng chức năng
├── views/                     Giao diện (layouts/, auth/, transactions/, budgets/, …)
├── public/
│   ├── css/  js/              CSS và JavaScript (app.js, transfer.js, reports.js, …)
│   └── uploads/               Ảnh hóa đơn (đã chặn chạy file PHP)
│
├── auth/  wallets/  categories/  transactions/  budgets/  notifications/
├── reports/  transfers/  banks/  settings/  admin/  webhooks/
│                              Các trang vào (entry point); mỗi file chỉ gọi một controller
│
├── migrations/                SQL nâng cấp database cũ (002–005, repair, create_admin)
├── tools/seed_demo.php        Tạo dữ liệu mẫu (xóa trước khi nộp)
└── docs/TESTING.md            Bảng kiểm thử
```

Luồng một yêu cầu: trình duyệt → trang vào (vd. `transactions/add.php`) → `core/bootstrap.php`
→ Controller → Model (truy vấn bằng PDO) → View (HTML).

## 9. Cơ sở dữ liệu và các file migration

**8 bảng:**
`users` (kèm số tài khoản 10 số, `role`, trạng thái khóa) · `wallets` · `categories` · `transactions` (kèm `external_ref` chống trùng) ·
`budgets` · `notifications` · `bank_links` · `transfers`.

**Cài mới:** chỉ cần import `personal_finance_tracker.sql` (đã gồm mọi thứ).

**Nâng cấp database cũ không muốn mất dữ liệu** – chạy theo thứ tự trong tab **SQL** (đúng database):

| File trong `migrations/` | Thêm |
|---|---|
| `002_bank_links.sql` | Bảng `bank_links`, cột `transactions.external_ref` |
| `003_transfers.sql` | Cột `users.account_number`, bảng `transfers` |
| `004_admin.sql` | Cột `users.role` |
| `005_lock_users.sql` | Các cột khóa tài khoản (`is_locked`, `lock_reason`, …) |
| `repair.sql` | **Một file vá tất cả**, chạy lại nhiều lần được; chỉ thêm phần còn thiếu |
| `create_admin.sql` | Tạo / đặt lại tài khoản `admin@example.com` |

> Gặp lỗi kiểu *Table … doesn't exist*, *Unknown column 'external_ref'* hoặc *Duplicate column name* thì dùng `repair.sql`.

---

## 10. Xử lý lỗi thường gặp

| Hiện tượng | Nguyên nhân và cách xử lý |
|---|---|
| `404 Not Found` khi mở web | Thư mục không đúng tên / vị trí. Phải là `C:\wamp64\www\finance-tracker\` và `BASE_URL` khớp. Biểu tượng Wamp phải xanh |
| Trang trắng | Bật `APP_DEBUG = true` để thấy lỗi, hoặc xem log tại `C:\wamp64\logs\php_error.log` |
| `Lỗi kết nối CSDL` / `Access denied` | Sai `DB_USER`/`DB_PASS`, hoặc MySQL chưa chạy (biểu tượng Wamp chưa xanh) |
| `Unknown database` | `DB_NAME` không trùng tên database đã tạo |
| `Table '…users' doesn't exist` / `bank_links doesn't exist` | **Đang kết nối nhầm database** (kiểm tra `DB_NAME`) hoặc chưa import / chạy migration vào đúng database |
| `Unknown column 'external_ref'` hoặc `'account_number'` / `'role'` | Database cũ thiếu cột: chạy `migrations/repair.sql` |
| `#1060 Duplicate column name` khi chạy migration | Cột đã có sẵn → bỏ qua migration đó, hoặc dùng `repair.sql` |
| "Chưa cài thư viện xuất file" | Chưa chạy `composer install` (Bước 8) |
| `'composer' is not recognized` | Chưa cài Composer, hoặc chưa mở lại cmd sau khi cài |
| Composer báo yêu cầu PHP hoặc thiếu `ext-zip`, `ext-gd` | Dùng PHP ≥ 8.1 cho Composer và bật extension (Bước 3) |
| Không upload được ảnh hóa đơn | Chưa nâng `upload_max_filesize` / `post_max_size` (Bước 4), hoặc `public/uploads` không ghi được |
| Giao diện thiếu biểu tượng, biểu đồ hoặc mã QR | Máy không có Internet (các thư viện này nạp từ CDN) |
| Sửa code / CSS mà web không đổi | Bấm **Ctrl + F5** để xóa bộ nhớ đệm của trình duyệt |
| Đăng nhập báo "Email hoặc mật khẩu không đúng" với tài khoản demo | Tài khoản chưa được tạo: chạy `tools/seed_demo.php`, hoặc dán `migrations/create_admin.sql` |
| "Tài khoản của bạn đã bị khóa. Lý do: …" | Admin đã khóa tài khoản; liên hệ admin để mở khóa |
| Webhook SePay trả `401` | API Key sai, hoặc Apache làm mất header `Authorization` (kiểm tra `webhooks/.htaccess` và module `mod_setenvif` đã bật) |
| Webhook không bao giờ tới | Đang dùng `localhost`: cần ngrok + `PUBLIC_BASE_URL` (mục 7.3) |
| Điện thoại quét QR không mở được | Dùng IP máy thay vì `localhost`, cùng Wi-Fi, **Put Online**, mở cổng 80 trên tường lửa (mục 7.2) |
| Các thư mục `config/`, `core/`… vẫn mở được qua trình duyệt | Apache chưa cho dùng `.htaccess`: đặt `AllowOverride All` cho thư mục `www` rồi restart |
| Hiện cảnh báo/lỗi `never` hoặc cú pháp lạ | Web đang chạy PHP < 8.1: chọn PHP ≥ 8.1 (Bước 2) |

---

## 11. Bảo mật

- Mọi truy vấn dùng **prepared statements** (PDO); mật khẩu lưu bằng `password_hash`.
- Mọi biểu mẫu POST có **token CSRF**; đăng xuất cũng bằng POST.
- Dữ liệu hiển thị được **escape** (`e()`) để chống XSS.
- Mọi truy vấn lọc theo `user_id`: người dùng này không xem hay sửa được dữ liệu của người khác.
- Ảnh hóa đơn: kiểm tra loại file thật (không tin đuôi file), giới hạn 5 MB, tên ngẫu nhiên, thư mục upload chặn chạy PHP.
- Ô văn bản khi xuất Excel luôn ghi dạng chuỗi (chống công thức độc hại).
- Chống dò mật khẩu: sai 5 lần bị khóa 5 phút. Phiên đăng nhập được kiểm tra lại mỗi yêu cầu (tài khoản bị khóa là bị đăng xuất ngay).
- Chuyển tiền: xác nhận 2 bước, mã dùng một lần chống gửi trùng, khóa ví khi trừ tiền, tên người nhận được che khi tra cứu.
- Webhook xác thực bằng API Key riêng của từng liên kết và đối chiếu số tài khoản.
- Thư mục mã nguồn (`config/`, `core/`, `models/`, `controllers/`, `views/`, `docs/`, `migrations/`) bị chặn truy cập trực tiếp bằng `.htaccess`.

## 12. Kiểm thử

Bảng kiểm thử thủ công gồm khoảng **100 ca** (tài khoản, số dư ví, upload ảnh, ngân sách, xuất file, chuyển tiền, liên kết ngân hàng, quản trị, bảo mật, giao diện)
nằm ở **`docs/TESTING.md`**. Cách dùng: chạy `tools/seed_demo.php`, làm lần lượt từng ca và đánh dấu ✅/❌.

Ghi chú: mã nguồn đã được rà soát tĩnh (cú pháp, escape đầu ra, SQL, CSRF). Phần thử trên Wamp thật và kết nối SePay thật cần thực hiện theo bảng kiểm thử.

## 13. Trước khi nộp bài

- [ ] Xóa `setup_check.php` và thư mục `tools/`
- [ ] Đặt `APP_DEBUG` thành `false` trong `config/config.php`
- [ ] Xóa hoặc đổi mật khẩu các tài khoản demo (`demo`, `demo2`, `admin`)
- [ ] Kèm file SQL (`personal_finance_tracker.sql`) và thư mục `vendor/` (hoặc nhắc người chấm chạy `composer install`)
- [ ] Kiểm tra lại bằng cách cài thử trên một máy khác theo đúng README này

## 14. Hạn chế đã biết

- Chuyển tiền chỉ là sổ nội bộ của ứng dụng, **không** phải chuyển khoản ngân hàng thật.
- Liên kết ngân hàng hiện chỉ hỗ trợ **SePay**; chưa có Casso.
- Chưa có: quên mật khẩu qua email, giao dịch định kỳ, nhập giao dịch hàng loạt từ file, chuyển tiền giữa các ví của cùng một người.
- Khóa tài khoản chỉ lưu lần khóa gần nhất, chưa có nhật ký lịch sử khóa.
- Giao diện tối ưu cho máy tính.
