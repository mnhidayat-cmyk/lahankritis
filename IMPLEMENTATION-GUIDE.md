# LAHAN KRITIS - IMPLEMENTASI DATABASE DAN BACKEND

## Panduan Lengkap Integrasi CI3 + Oracle 19c + GeoJSON

### Status: Migration Berkala

Dokumen ini menjelaskan semua file yang telah dibuat dan langkah selanjutnya untuk menyelesaikan migrasi.

---

## BAGIAN 1: STRUKTUR FILE YANG TELAH DIBUAT

### 1. DATABASE MIGRATIONS (`application/migrations/`)

Semua file SQL untuk membuat tabel dan struktur database:

```
001_create_m_wilayah_sungai_table.sql       # Master data - 5 wilayah sungai
002_create_m_role_table.sql                 # Master role: Admin, WS Manager, Data Entry, Viewer
003_create_tbl_user_table.sql               # Transactional - user dengan autentikasi
004_create_m_kategori_kritis_table.sql      # Master kategori kritis (Sangat Kritis, Kritis, dll)
005_create_m_jenis_vegetasi_table.sql       # Master jenis vegetasi (8 tipe)
006_create_tbl_lahan_kritis_table.sql       # Transactional - data lahan kritis utama
007_create_tbl_real_solo_table.sql          # Transactional - area konservasi (solusi)
008_create_tbl_konservasi_roadmap_table.sql # Transactional - rencana konservasi tahunan
009_create_tbl_upload_geojson_table.sql     # Transactional - tracking upload GeoJSON
010_create_tbl_audit_log_table.sql          # Transactional - audit trail semua aksi
```

**Cara menjalankan:**

```bash
# Login ke Oracle dengan sqlplus
sqlplus username/password@localhost:1521/ORCL

# Jalankan setiap file migration
@001_create_m_wilayah_sungai_table.sql
@002_create_m_role_table.sql
... (dan seterusnya)

# Verifikasi
DESC m_wilayah_sungai;
SELECT * FROM m_wilayah_sungai;
```

---

### 2. MODELS (`application/models/`)

**Sudah dibuat:**

1. **Wilayah_sungai_model.php** - CRUD untuk master wilayah sungai
2. **User_model.php** - CRUD user, autentikasi, password reset
3. **Lahan_kritis_model.php** - CRUD data lahan kritis dengan verifikasi
4. **Real_solo_model.php** - CRUD area konservasi
5. **Konservasi_roadmap_model.php** - CRUD roadmap konservasi
6. **Upload_geojson_model.php** - Tracking upload GeoJSON
7. **Audit_log_model.php** - Mencatat semua aktivitas pengguna

**Metode penting:**

- `get_all()` - Dapatkan semua records
- `get_by_id()` - Dapatkan by ID
- `insert()` - Tambah data baru
- `update()` - Update data
- Metode spesifik seperti `get_by_watershed()`, `verify()`, dll

**Contoh penggunaan di Controller:**

```php
$this->load->model('Lahan_kritis_model');
$data = $this->Lahan_kritis_model->get_by_watershed($ws_id);
```

---

### 3. LIBRARIES (`application/libraries/`)

**Auth_lib.php - Autentikasi dan JWT Token**

- `encode_token()` - Generate JWT token
- `decode_token()` - Verifikasi JWT token
- `verify_credentials()` - Validasi username/password
- `hash_password()` - Hash password dengan bcrypt
- `check_permission()` - Cek role/permission
- `is_admin()`, `is_manager()`, `is_data_entry()` - Cek role

**Geojson_lib.php - Pemrosesan GeoJSON**

- `parse()` - Parse string GeoJSON
- `validate()` - Validasi struktur GeoJSON
- `get_features()` - Ekstrak features
- `get_centroid()` - Hitung centroid/titik pusat
- `calculate_area()` - Hitung luas polygon
- `to_wkt()` - Konversi ke WKT format
- `to_sdo_geometry()` - Konversi untuk Oracle Spatial

**Spatial_lib.php - Operasi Spasial**

- `calculate_distance()` - Jarak antar titik (haversine)
- `calculate_polygon_area()` - Luas polygon dalam m²
- `get_polygon_centroid()` - Pusat polygon
- `point_in_polygon()` - Cek titik dalam polygon
- `decimal_to_dms()` / `dms_to_decimal()` - Konversi koordinat

---

## BAGIAN 2: LANGKAH-LANGKAH IMPLEMENTASI

### STEP 1: Setup Database (SUDAH SIAP)

```
✅ Database schema dengan 10 tabel
✅ Spatial indexes untuk geometry
✅ Foreign keys dan constraints
✅ Sequences untuk auto-increment
✅ Master data (5 wilayah, 4 kategori, 8 vegetasi, 4 role)
```

### STEP 2: Konfigurasi CI3 (PERLU DILAKUKAN)

**File: `application/config/database.php`**

```php
$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',
    'username' => 'username_oracle',
    'password' => 'password_oracle',
    'database' => 'ORCL',  // Oracle SID
    'dbdriver' => 'oci8',  // Oracle OCI8 driver
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'AL32UTF8',
    'dbcollat' => '',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);
```

**File: `application/config/config.php`**

```php
// JWT Configuration
$config['jwt_secret_key'] = 'your_secret_key_at_least_32_chars_long_for_security';
$config['jwt_expiry'] = 604800; // 7 days in seconds

// Session Configuration
$config['sess_driver'] = 'database'; // or 'files'
$config['sess_cookie_name'] = 'lahankritis_session';
$config['sess_expiration'] = 7200; // 2 hours
$config['sess_match_ip'] = FALSE;
$config['sess_match_useragent'] = TRUE;
$config['sess_save_path'] = 'tbl_sessions'; // table name if using database driver

// Upload Configuration
$config['upload_path'] = './uploads/geojson/';
$config['upload_allowed_types'] = 'geojson|json|txt';
$config['upload_max_size'] = 10240; // 10MB in KB
$config['upload_max_width'] = '';
$config['upload_max_height'] = '';
```

**File: `application/config/autoload.php`**

```php
// Auto-load libraries
$autoload['libraries'] = array('database', 'session', 'form_validation', 'upload');

// Auto-load models
$autoload['model'] = array('Wilayah_sungai_model', 'User_model');

// Auto-load helpers
$autoload['helper'] = array('url', 'form', 'file', 'date');
```

### STEP 3: Konfigurasi Routes (PERLU DILAKUKAN)

**File: `application/config/routes.php`**

```php
// Authentication routes
$route['auth/login'] = 'auth/login';
$route['auth/logout'] = 'auth/logout';
$route['auth/register'] = 'auth/register';
$route['auth/forgot-password'] = 'auth/forgot_password';

// Map routes
$route['map'] = 'map/index';
$route['map/(:any)'] = 'map/view/$1';
$route['map/data/(:any)'] = 'map/get_data/$1';

// Data management routes
$route['data'] = 'data/index';
$route['data/create'] = 'data/create';
$route['data/edit/(:num)'] = 'data/edit/$1';
$route['data/delete/(:num)'] = 'data/delete/$1';

// Upload routes
$route['upload'] = 'upload/index';
$route['upload/process'] = 'upload/process';
$route['upload/status/(:num)'] = 'upload/get_status/$1';

// API routes
$route['api/v1/lahan-kritis'] = 'api/lahan_kritis/get_all';
$route['api/v1/lahan-kritis/(:num)'] = 'api/lahan_kritis/get/$1';
$route['api/v1/watershed/(:num)/data'] = 'api/lahan_kritis/get_by_ws/$1';

// Default route
$route['default_controller'] = 'map';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
```

---

### STEP 3B: Environment Variables (OPSIONAL)

**File: `.env` (di root project)**

```
CI_ENVIRONMENT = development

# Database
DB_HOSTNAME = localhost
DB_USERNAME = oracle_user
DB_PASSWORD = oracle_password
DB_NAME = ORCL
DB_DRIVER = oci8

# JWT
JWT_SECRET = your_super_secret_key_32_chars_or_more_long

# Aplikasi
APP_NAME = Lahan Kritis WS
APP_DOMAIN = lahankritis.test
APP_DEBUG = true
```

---

## BAGIAN 3: CONTROLLERS (TEMPLATE DAN STRUKTUR)

### AUTH CONTROLLER TEMPLATE

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('Auth_lib');
        $this->load->library('form_validation');
    }

    /**
     * Login page
     */
    public function login() {
        // Jika sudah login, redirect ke map
        if ($this->session->has_userdata('user_id')) {
            redirect('map');
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('auth/login');
            } else {
                $username = $this->input->post('username');
                $password = $this->input->post('password');

                $user = $this->auth_lib->verify_credentials($username, $password);

                if ($user) {
                    // Set session
                    $session_data = [
                        'user_id' => $user['user_id'],
                        'username' => $user['username'],
                        'nama_lengkap' => $user['nama_lengkap'],
                        'email' => $user['email'],
                        'role_id' => $user['role_id'],
                        'ws_id' => $user['ws_id']
                    ];

                    $this->session->set_userdata($session_data);
                    $this->User_model->update_last_login($user['user_id']);

                    // Log activity
                    $this->load->model('Audit_log_model');
                    $this->Audit_log_model->log_activity([
                        'aktivitas' => 'LOGIN',
                        'modul' => 'AUTH',
                        'status_aksi' => 'SUCCESS'
                    ]);

                    redirect('map');
                } else {
                    $this->session->set_flashdata('error', 'Username atau password salah!');
                    redirect('auth/login');
                }
            }
        } else {
            $this->load->view('auth/login');
        }
    }

    /**
     * Logout
     */
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
?>
```

---

## BAGIAN 4: VIEWS YANG PERLU DIBUAT

### Views untuk Peta Interaktif

```
application/views/
├── auth/
│   ├── login.php
│   ├── register.php
│   └── forgot_password.php
├── map/
│   ├── index.php (Halaman peta utama)
│   ├── view.php (Detail lahan kritis)
│   └── data_table.php (Tabel data lahan)
├── data/
│   ├── list.php (List lahan kritis)
│   ├── form.php (Form input lahan)
│   └── edit.php (Edit lahan)
├── upload/
│   ├── index.php (Upload GeoJSON)
│   └── status.php (Status upload)
└── templates/
    ├── header.php
    ├── footer.php
    └── sidebar.php
```

---

## BAGIAN 5: API ENDPOINTS (REST)

### GET /api/v1/lahan-kritis

Dapatkan semua data lahan kritis

```json
Query Parameters:
- ws_id: (optional) Filter by watershed
- kategori_id: (optional) Filter by category
- verified: (optional) 0 or 1

Response:
{
    "success": true,
    "total": 150,
    "data": [
        {
            "lahan_kritis_id": 1,
            "nama_area": "Lahan Kritis Area A",
            "ws_id": 1,
            "kategori_id": 1,
            "luas_hektar": 250.5,
            "koordinat_lon": 111.567,
            "koordinat_lat": -6.816
        }
    ]
}
```

### GET /api/v1/lahan-kritis/{id}

Dapatkan detail lahan kritis spesifik

### POST /api/v1/lahan-kritis

Buat data lahan kritis baru (memerlukan autentikasi)

---

## BAGIAN 6: IMPORT DATA DARI GEOJSON

File `/lahankritis/data/SoloKritis_16.js` dan lainnya perlu di-import ke database.

```php
// Contoh script import (bisa dijalankan via CLI atau controller)
$geojson_file = 'lahankritis/data/SoloKritis_16.js';
$geojson_string = file_get_contents($geojson_file);

// Parse dan simpan ke database
$this->load->library('Geojson_lib');
$geojson = $this->geojson_lib->parse($geojson_string);

foreach ($geojson['features'] as $feature) {
    $properties = $feature['properties'];
    $geometry = $feature['geometry'];

    // Hitung area dan centroid
    $this->load->library('Spatial_lib');
    $area_m2 = $this->spatial_lib->calculate_polygon_area($geometry['coordinates'][0]);
    $centroid = $this->spatial_lib->get_polygon_centroid($geometry['coordinates'][0]);

    // Simpan ke database
    $data = [
        'ws_id' => 1, // Bengawan Solo
        'kategori_id' => $properties['DN'] == 79 ? 2 : 3,
        'nama_area' => 'Area ' . $i++,
        'koordinat_lon' => $centroid['lon'],
        'koordinat_lat' => $centroid['lat'],
        'luas_m2' => $area_m2,
        'luas_hektar' => round($area_m2 / 10000, 2),
        'geom' => $this->spatial_lib->create_sdo_geometry('POLYGON', $geometry['coordinates'][0]),
        'data_source' => 'GeoJSON Import',
        'is_active' => 1
    ];

    $this->Lahan_kritis_model->insert($data);
}
```

---

## BAGIAN 7: INSTALASI DAN TESTING

### 1. Setup Database

```bash
sqlplus username/password@localhost:1521/ORCL < 001_create_m_wilayah_sungai_table.sql
sqlplus username/password@localhost:1521/ORCL < 002_create_m_role_table.sql
# ... dan seterusnya untuk semua 10 file
```

### 2. Verifikasi Koneksi CI3

```php
// Test di application/controllers/Welcome.php atau file test
public function test_db() {
    $this->load->database();
    if ($this->db->conn_id) {
        echo "Database connection successful!";
    } else {
        echo "Database connection failed!";
    }
}
```

### 3. Test Models

```php
$this->load->model('Wilayah_sungai_model');
$watersheds = $this->Wilayah_sungai_model->get_all();
print_r($watersheds);
```

### 4. Test Authentication

```php
$this->load->library('Auth_lib');
$user = $this->Auth_lib->verify_credentials('admin', 'admin123');
if ($user) {
    echo "Authentication successful!";
}
```

---

## CHECKLIST IMPLEMENTASI

- [ ] 1. Jalankan semua 10 file migration SQL
- [ ] 2. Konfigurasi database.php dengan koneksi Oracle
- [ ] 3. Konfigurasi config.php (JWT, upload, session)
- [ ] 4. Konfigurasi autoload.php
- [ ] 5. Konfigurasi routes.php
- [ ] 6. Buat Auth Controller dan login view
- [ ] 7. Buat Map Controller dan map view dengan Leaflet
- [ ] 8. Buat Data Controller untuk CRUD lahan kritis
- [ ] 9. Buat Upload Controller untuk GeoJSON import
- [ ] 10. Buat API Controller untuk REST endpoints
- [ ] 11. Import data dari GeoJSON files
- [ ] 12. Testing semua functionality
- [ ] 13. Deploy ke production

---

## CATATAN PENTING

1. **Pastikan PHP OCI8 extension sudah diinstall**

   ```
   php -m | grep oci
   ```

2. **Set upload directory permissions**

   ```bash
   chmod 755 uploads/geojson/
   ```

3. **JWT Secret Key harus unik dan aman**

   - Generate: `php -r "echo bin2hex(random_bytes(32));"`

4. **Test dengan curl sebelum build frontend**
   ```bash
   curl -X POST http://lahankritis.test/api/v1/login \
        -H "Content-Type: application/json" \
        -d '{"username":"admin","password":"admin123"}'
   ```

---

**Dokumen terakhir diupdate:** 2024
**Status:** Draft - Siap Implementasi
