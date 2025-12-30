# Dokumentasi Migrasi ke Database & Authentication

**Aplikasi Peta Lahan Kritis Multi-Wilayah Sungai**

---

## 📋 Daftar Isi

1. [Overview Sistem](#overview-sistem)
2. [Stack Teknologi](#stack-teknologi)
3. [Arsitektur Sistem](#arsitektur-sistem)
4. [Database Schema](#database-schema)
5. [User Authentication](#user-authentication)
6. [Fitur CRUD Data](#fitur-crud-data)
7. [Upload GeoJSON](#upload-geojson)
8. [Drawing Tools](#drawing-tools)
9. [API Endpoints](#api-endpoints)
10. [Installation & Setup](#installation--setup)
11. [Development Workflow](#development-workflow)

---

## Overview Sistem

### Tujuan Migrasi

- **Database Centralized**: Pindahkan data dari static GeoJSON ke Oracle 19c
- **User Authentication**: Implementasi sistem login untuk kontrol akses
- **Data Management**: Fitur CRUD lengkap untuk menambah, edit, delete data lahan kritis
- **Data Input**: 2 metode input data:
  - Upload GeoJSON file
  - Draw feature langsung di peta (polygon/point)

### Benefit

- Data lebih terstruktur dan aman
- Real-time data updates
- User management & audit trail
- Scalability untuk data besar
- API-driven architecture

---

## Stack Teknologi

### Backend

- **Framework**: CodeIgniter 3 (CI3)
- **Database**: Oracle 19c
- **Language**: PHP 7.4+
- **Geospatial**: Oracle Spatial (SDO_GEOMETRY)

### Frontend

- **Mapping**: Leaflet.js (sudah ada)
- **Drawing**: Leaflet Draw / Leaflet.Path.Drag
- **File Upload**: Dropzone.js / HTML5 File API
- **GeoJSON Parser**: Leaflet GeoJSON

### Development

- **Domain**: `lahankritis.test`
- **Versioning**: Git
- **Documentation**: Markdown

---

## Arsitektur Sistem

### Directory Structure CI3

```
lahankritis-ci3/
├── application/
│   ├── config/
│   │   ├── config.php
│   │   ├── database.php
│   │   ├── autoload.php
│   │   └── routes.php
│   ├── controllers/
│   │   ├── Home.php
│   │   ├── Auth.php
│   │   ├── Map.php
│   │   ├── Data.php
│   │   └── Export.php
│   ├── models/
│   │   ├── Auth_model.php
│   │   ├── User_model.php
│   │   ├── Wilayah_sungai_model.php
│   │   ├── Lahan_kritis_model.php
│   │   ├── Real_solo_model.php
│   │   ├── Konservasi_model.php
│   │   └── Upload_geojson_model.php
│   ├── views/
│   │   ├── login.php
│   │   ├── map.php
│   │   ├── data_management.php
│   │   ├── import_geojson.php
│   │   └── draw_tools.php
│   ├── libraries/
│   │   ├── Auth_lib.php
│   │   ├── Geojson_lib.php
│   │   ├── Spatial_lib.php
│   │   └── Upload_lib.php
│   └── migrations/
│       ├── 001_create_user_table.php
│       ├── 002_create_wilayah_sungai_table.php
│       ├── 003_create_lahan_kritis_table.php
│       └── ...
├── assets/
│   ├── css/
│   ├── js/
│   └── uploads/
├── views/
│   └── (public views)
└── docs/
    └── (documentation)
```

---

## Database Schema

### 1. **Tabel Master (m\_) - Referensi Data**

#### `m_wilayah_sungai`

```sql
CREATE TABLE m_wilayah_sungai (
    ws_id           NUMBER(5) PRIMARY KEY,
    ws_code         VARCHAR2(50) NOT NULL UNIQUE,
    ws_name         VARCHAR2(100) NOT NULL,
    ws_region       VARCHAR2(200),
    ws_icon         VARCHAR2(10),
    geometry        SDO_GEOMETRY,
    created_date    DATE DEFAULT SYSDATE,
    created_by      VARCHAR2(50),
    updated_date    DATE,
    updated_by      VARCHAR2(50),
    is_active       CHAR(1) DEFAULT 'Y'
);
```

#### `m_kategori_kritis`

```sql
CREATE TABLE m_kategori_kritis (
    kategori_id     NUMBER(3) PRIMARY KEY,
    kategori_name   VARCHAR2(50),
    dn_min          NUMBER(3),
    dn_max          NUMBER(3),
    color_hex       VARCHAR2(7),
    description     VARCHAR2(255)
);
```

#### `m_jenis_vegetasi`

```sql
CREATE TABLE m_jenis_vegetasi (
    veg_id          NUMBER(5) PRIMARY KEY,
    veg_name        VARCHAR2(100) NOT NULL,
    veg_code        VARCHAR2(20) UNIQUE,
    description     VARCHAR2(255)
);
```

#### `m_role`

```sql
CREATE TABLE m_role (
    role_id         NUMBER(3) PRIMARY KEY,
    role_name       VARCHAR2(50) NOT NULL,
    description     VARCHAR2(255),
    permissions     CLOB -- JSON format
);
```

---

### 2. **Tabel Data Bergerak (tbl\_) - Transactional Data**

#### `tbl_user`

```sql
CREATE TABLE tbl_user (
    user_id         NUMBER(5) PRIMARY KEY,
    username        VARCHAR2(50) NOT NULL UNIQUE,
    email           VARCHAR2(100) NOT NULL UNIQUE,
    password_hash   VARCHAR2(255) NOT NULL,
    full_name       VARCHAR2(100),
    role_id         NUMBER(3) REFERENCES m_role(role_id),
    ws_id           NUMBER(5) REFERENCES m_wilayah_sungai(ws_id),
    is_active       CHAR(1) DEFAULT 'Y',
    last_login      DATE,
    created_date    DATE DEFAULT SYSDATE,
    created_by      VARCHAR2(50),
    updated_date    DATE,
    updated_by      VARCHAR2(50)
);
```

#### `tbl_lahan_kritis`

```sql
CREATE TABLE tbl_lahan_kritis (
    lahan_id        NUMBER(10) PRIMARY KEY,
    ws_id           NUMBER(5) NOT NULL REFERENCES m_wilayah_sungai(ws_id),
    kategori_id     NUMBER(3) REFERENCES m_kategori_kritis(kategori_id),
    dn_value        NUMBER(3),
    luas_m2         NUMBER(15,2),
    luas_hektar     NUMBER(10,2),
    geometry        SDO_GEOMETRY NOT NULL,
    koordinat_lon   NUMBER(12,8),
    koordinat_lat   NUMBER(12,8),
    source          VARCHAR2(50), -- 'manual_draw', 'geojson_upload', 'qgis2web_original'
    created_date    DATE DEFAULT SYSDATE,
    created_by      VARCHAR2(50) NOT NULL,
    updated_date    DATE,
    updated_by      VARCHAR2(50)
);
```

#### `tbl_real_solo`

```sql
CREATE TABLE tbl_real_solo (
    real_solo_id    NUMBER(10) PRIMARY KEY,
    ws_id           NUMBER(5) NOT NULL REFERENCES m_wilayah_sungai(ws_id),
    location_name   VARCHAR2(150),
    geometry        SDO_GEOMETRY NOT NULL,
    luas_m2         NUMBER(15,2),
    luas_hektar     NUMBER(10,2),
    jumlah_pohon    NUMBER(6),
    year_created    NUMBER(4),
    description     VARCHAR2(500),
    created_date    DATE DEFAULT SYSDATE,
    created_by      VARCHAR2(50),
    updated_date    DATE,
    updated_by      VARCHAR2(50)
);
```

#### `tbl_konservasi_roadmap`

```sql
CREATE TABLE tbl_konservasi_roadmap (
    konservasi_id   NUMBER(10) PRIMARY KEY,
    ws_id           NUMBER(5) NOT NULL REFERENCES m_wilayah_sungai(ws_id),
    area_code       VARCHAR2(50),
    geometry        SDO_GEOMETRY NOT NULL,
    luas_rencana    NUMBER(15,2),
    veg_id          NUMBER(5) REFERENCES m_jenis_vegetasi(veg_id),
    tahun_rencana   NUMBER(4),
    status          VARCHAR2(50), -- 'planned', 'in_progress', 'completed'
    created_date    DATE DEFAULT SYSDATE,
    created_by      VARCHAR2(50),
    updated_date    DATE,
    updated_by      VARCHAR2(50)
);
```

#### `tbl_upload_geojson`

```sql
CREATE TABLE tbl_upload_geojson (
    upload_id       NUMBER(10) PRIMARY KEY,
    user_id         NUMBER(5) NOT NULL REFERENCES tbl_user(user_id),
    ws_id           NUMBER(5) NOT NULL REFERENCES m_wilayah_sungai(ws_id),
    filename        VARCHAR2(255),
    file_path       VARCHAR2(500),
    file_size       NUMBER(10),
    total_features  NUMBER(5),
    status          VARCHAR2(50), -- 'uploaded', 'processing', 'success', 'error'
    error_message   VARCHAR2(1000),
    created_date    DATE DEFAULT SYSDATE,
    imported_count  NUMBER(5),
    skipped_count   NUMBER(5)
);
```

#### `tbl_audit_log`

```sql
CREATE TABLE tbl_audit_log (
    log_id          NUMBER(15) PRIMARY KEY,
    user_id         NUMBER(5) REFERENCES tbl_user(user_id),
    action          VARCHAR2(100),
    table_name      VARCHAR2(50),
    record_id       NUMBER(10),
    old_value       CLOB,
    new_value       CLOB,
    created_date    DATE DEFAULT SYSDATE,
    ip_address      VARCHAR2(50)
);
```

---

### 3. **Indexes untuk Performance**

```sql
-- Spatial Index untuk GeoJSON queries
CREATE INDEX idx_lahan_kritis_geometry ON tbl_lahan_kritis(geometry)
    INDEXTYPE IS MDSYS.SPATIAL_INDEX;

CREATE INDEX idx_real_solo_geometry ON tbl_real_solo(geometry)
    INDEXTYPE IS MDSYS.SPATIAL_INDEX;

CREATE INDEX idx_konservasi_geometry ON tbl_konservasi_roadmap(geometry)
    INDEXTYPE IS MDSYS.SPATIAL_INDEX;

-- Regular Indexes
CREATE INDEX idx_lahan_kritis_ws_id ON tbl_lahan_kritis(ws_id);
CREATE INDEX idx_lahan_kritis_kategori ON tbl_lahan_kritis(kategori_id);
CREATE INDEX idx_user_username ON tbl_user(username);
CREATE INDEX idx_user_email ON tbl_user(email);
CREATE INDEX idx_audit_user_date ON tbl_audit_log(user_id, created_date);
```

---

## User Authentication

### 1. **User Roles & Permissions**

```json
{
  "admin": {
    "permissions": [
      "user_management",
      "data_crud_all_ws",
      "import_geojson",
      "export_data",
      "view_audit_log",
      "system_settings"
    ]
  },
  "ws_manager": {
    "permissions": [
      "data_crud_own_ws",
      "import_geojson_own_ws",
      "export_own_ws_data",
      "view_own_ws_audit"
    ]
  },
  "data_entry": {
    "permissions": [
      "data_create_own_ws",
      "data_edit_own_entry",
      "import_geojson_own_ws"
    ]
  },
  "viewer": {
    "permissions": ["view_map", "view_data_own_ws"]
  }
}
```

### 2. **Authentication Flow**

```
┌─────────────┐
│  User Login │
└──────┬──────┘
       │ POST /auth/login
       ▼
┌──────────────────────┐
│ Validate Credentials │
│ (Check tbl_user)     │
└──────┬───────────────┘
       │ Success
       ▼
┌──────────────────────┐
│ Generate JWT Token   │
│ (expires in 24h)     │
└──────┬───────────────┘
       │
       ▼
┌──────────────────────┐
│ Set Session Cookie   │
│ Store in localStorage│
└──────┬───────────────┘
       │
       ▼
┌──────────────────────┐
│ Redirect to Map      │
└──────────────────────┘
```

### 3. **Login Page Layout**

```html
<!-- views/login.php -->
<form method="POST" action="/auth/authenticate">
  <input type="email" name="email" required />
  <input type="password" name="password" required />
  <select name="ws_id">
    <option value="">-- Pilih Wilayah Sungai --</option>
    <!-- Load dari m_wilayah_sungai -->
  </select>
  <button type="submit">Login</button>
  <a href="/auth/register">Daftar Akun Baru</a>
  <a href="/auth/forgot-password">Lupa Password?</a>
</form>
```

### 4. **Session Management**

- **Session Driver**: Database (tbl_ci_sessions)
- **Timeout**: 24 jam
- **Token Type**: JWT (JSON Web Token)
- **Token Storage**: localStorage (browser) + session cookie (httpOnly)

---

## Fitur CRUD Data

### 1. **Menambah Data Lahan Kritis**

#### Via Form Manual

```
Form → Validate → Convert to GeoJSON → Save to DB
```

#### Via Upload GeoJSON

```
Upload File → Validate Structure → Parse Features →
Spatial Check → Save to DB → Generate Report
```

#### Via Draw Tools

```
Draw Polygon/Point → Capture Geometry →
Extract Metadata → Save to DB → Update Map
```

---

### 2. **Controller Structure**

#### `Data.php` (Main CRUD Controller)

```php
<?php
class Data extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Lahan_kritis_model');
        $this->load->library('Auth_lib');
        $this->auth_lib->check_login();
    }

    // List semua data lahan kritis
    public function index() {
        $ws_id = $this->session->userdata('ws_id');
        $data['lahan'] = $this->Lahan_kritis_model->get_by_ws($ws_id);
        $this->load->view('data_list', $data);
    }

    // Form tambah data
    public function create() {
        $this->load->view('data_form');
    }

    // Save data baru
    public function store() {
        $input = $this->input->post();
        $geometry = $this->parse_geometry($input);

        $data = array(
            'ws_id' => $this->session->userdata('ws_id'),
            'kategori_id' => $input['kategori_id'],
            'dn_value' => $input['dn_value'],
            'geometry' => $geometry,
            'source' => 'manual_entry',
            'created_by' => $this->session->userdata('username')
        );

        $insert_id = $this->Lahan_kritis_model->insert($data);

        if ($insert_id) {
            $this->audit_log('INSERT', 'tbl_lahan_kritis', $insert_id, null, $data);
            $this->json_response(['status' => 'success', 'id' => $insert_id]);
        }
    }

    // Edit data
    public function edit($id) {
        $data['lahan'] = $this->Lahan_kritis_model->get($id);
        $this->load->view('data_form', $data);
    }

    // Update data
    public function update($id) {
        $old_data = $this->Lahan_kritis_model->get($id);
        $input = $this->input->post();

        $new_data = array(
            'kategori_id' => $input['kategori_id'],
            'dn_value' => $input['dn_value'],
            'updated_date' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('username')
        );

        $result = $this->Lahan_kritis_model->update($id, $new_data);

        if ($result) {
            $this->audit_log('UPDATE', 'tbl_lahan_kritis', $id, $old_data, $new_data);
            $this->json_response(['status' => 'success']);
        }
    }

    // Delete data
    public function delete($id) {
        $old_data = $this->Lahan_kritis_model->get($id);
        $result = $this->Lahan_kritis_model->delete($id);

        if ($result) {
            $this->audit_log('DELETE', 'tbl_lahan_kritis', $id, $old_data, null);
            $this->json_response(['status' => 'success']);
        }
    }

    // Get data untuk AJAX (peta)
    public function get_by_ws() {
        $ws_id = $this->input->get('ws_id');
        $data = $this->Lahan_kritis_model->get_geojson($ws_id);
        header('Content-Type: application/json');
        echo $data;
    }
}
?>
```

---

## Upload GeoJSON

### 1. **Upload Controller**

#### `Upload.php`

```php
<?php
class Upload extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Upload_geojson_model');
        $this->load->library(['Auth_lib', 'Geojson_lib']);
    }

    // Form upload
    public function form() {
        $this->load->view('import_geojson');
    }

    // Process upload
    public function process() {
        $config['upload_path'] = './assets/uploads/';
        $config['allowed_types'] = 'json|geojson';
        $config['max_size'] = 5120; // 5MB

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('geojson_file')) {
            $this->json_response(['status' => 'error', 'message' => $this->upload->display_errors()]);
            return;
        }

        $upload_data = $this->upload->data();
        $file_path = $upload_data['full_path'];

        // Parse & validate GeoJSON
        $geojson = $this->geojson_lib->parse_file($file_path);

        if (!$geojson) {
            unlink($file_path);
            $this->json_response(['status' => 'error', 'message' => 'Invalid GeoJSON format']);
            return;
        }

        // Save upload record
        $upload_record = array(
            'user_id' => $this->session->userdata('user_id'),
            'ws_id' => $this->input->post('ws_id'),
            'filename' => $upload_data['file_name'],
            'file_path' => $file_path,
            'file_size' => $upload_data['file_size'],
            'total_features' => count($geojson['features']),
            'status' => 'processing'
        );

        $upload_id = $this->Upload_geojson_model->insert($upload_record);

        // Process features
        $this->process_geojson_features($upload_id, $geojson);

        $this->json_response(['status' => 'success', 'upload_id' => $upload_id]);
    }

    // Process individual features
    private function process_geojson_features($upload_id, $geojson) {
        $imported = 0;
        $skipped = 0;
        $errors = [];

        foreach ($geojson['features'] as $feature) {
            try {
                $geometry = $this->geojson_lib->feature_to_sdo($feature['geometry']);

                $lahan_data = array(
                    'ws_id' => $this->input->post('ws_id'),
                    'geometry' => $geometry,
                    'source' => 'geojson_upload',
                    'created_by' => $this->session->userdata('username'),
                    'dn_value' => $feature['properties']['dn_value'] ?? null,
                    'kategori_id' => $this->get_kategori_from_dn($feature['properties']['dn_value'] ?? 0)
                );

                $this->db->insert('tbl_lahan_kritis', $lahan_data);
                $imported++;

            } catch (Exception $e) {
                $skipped++;
                $errors[] = $e->getMessage();
            }
        }

        // Update upload record
        $this->Upload_geojson_model->update($upload_id, array(
            'imported_count' => $imported,
            'skipped_count' => $skipped,
            'status' => ($skipped == 0) ? 'success' : 'completed_with_errors',
            'error_message' => implode('; ', array_slice($errors, 0, 5))
        ));
    }
}
?>
```

### 2. **Upload Form View**

```html
<!-- views/import_geojson.php -->
<div class="upload-container">
  <h2>Import Data dari GeoJSON</h2>

  <form id="upload-form" enctype="multipart/form-data">
    <div class="form-group">
      <label>Pilih Wilayah Sungai</label>
      <select name="ws_id" required>
        <!-- Load dari m_wilayah_sungai -->
      </select>
    </div>

    <div class="form-group">
      <label>Upload File GeoJSON</label>
      <input type="file" name="geojson_file" accept=".json,.geojson" required />
      <small>Max 5MB. Format: GeoJSON (.geojson or .json)</small>
    </div>

    <div id="drag-drop-area" class="drag-drop">
      <p>Atau drag & drop file di sini</p>
    </div>

    <button type="submit" class="btn btn-primary">Upload & Import</button>
  </form>

  <div id="upload-progress" style="display:none;">
    <div class="progress">
      <div class="progress-bar" id="progress-bar"></div>
    </div>
    <p id="progress-text">Uploading...</p>
  </div>

  <div id="upload-result"></div>
</div>

<script>
  $(document).ready(function () {
    // Drag & drop handler
    const dragDropArea = document.getElementById("drag-drop-area");

    dragDropArea.addEventListener("dragover", (e) => {
      e.preventDefault();
      dragDropArea.classList.add("active");
    });

    dragDropArea.addEventListener("dragleave", () => {
      dragDropArea.classList.remove("active");
    });

    dragDropArea.addEventListener("drop", (e) => {
      e.preventDefault();
      const files = e.dataTransfer.files;
      $('input[name="geojson_file"]').prop("files", files);
    });

    // Form submit
    $("#upload-form").on("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(this);

      $.ajax({
        url: "/upload/process",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        beforeSend: function () {
          $("#upload-progress").show();
        },
        success: function (response) {
          if (response.status === "success") {
            showResult("success", "Data berhasil diimport!");
            setTimeout(() => location.reload(), 2000);
          }
        },
        error: function (xhr) {
          showResult("error", xhr.responseJSON.message);
        },
      });
    });
  });
</script>
```

---

## Drawing Tools

### 1. **Drawing Controller Integration**

```php
<?php
class Map extends CI_Controller {

    public function draw_save() {
        $geometry_data = $this->input->post('geometry');
        $feature_type = $this->input->post('type'); // polygon, point, polyline

        // Convert Leaflet.Draw format to WKT/SDO_GEOMETRY
        $geometry = $this->spatial_lib->leaflet_to_sdo($geometry_data);

        $data = array(
            'ws_id' => $this->session->userdata('ws_id'),
            'geometry' => $geometry,
            'kategori_id' => $this->input->post('kategori_id'),
            'dn_value' => $this->input->post('dn_value'),
            'source' => 'manual_draw',
            'created_by' => $this->session->userdata('username')
        );

        $this->load->model('Lahan_kritis_model');
        $insert_id = $this->Lahan_kritis_model->insert($data);

        $this->json_response(['status' => 'success', 'id' => $insert_id]);
    }
}
?>
```

### 2. **Frontend Drawing Integration**

```javascript
// assets/js/draw-tools.js
var map = L.map("map").setView([0, 110], 10);

// Initialize Leaflet Draw
var drawnItems = new L.FeatureGroup();
map.addLayer(drawnItems);

var drawControl = new L.Control.Draw({
  draw: {
    polygon: true,
    polyline: false,
    rectangle: false,
    circle: false,
    marker: true,
  },
  edit: {
    featureGroup: drawnItems,
    remove: true,
  },
});
map.addControl(drawControl);

// Handle draw events
map.on("draw:created", function (e) {
  var layer = e.layer;
  drawnItems.addLayer(layer);

  // Show modal untuk input data
  showDrawDataModal(layer);
});

function showDrawDataModal(layer) {
  var geometry = layer.toGeoJSON().geometry;

  const form = `
        <form id="draw-data-form">
            <div class="form-group">
                <label>Kategori Kritis</label>
                <select name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="1">Tidak Kritis</option>
                    <option value="2">Potensial Kritis</option>
                    <option value="3">Agak Kritis</option>
                    <option value="4">Kritis</option>
                    <option value="5">Sangat Kritis</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>DN Value</label>
                <input type="number" name="dn_value" min="0" max="255">
            </div>
            
            <button type="submit" class="btn btn-success">Simpan</button>
            <button type="button" class="btn btn-secondary" onclick="drawnItems.removeLayer(layer)">Batal</button>
        </form>
    `;

  // Show in modal
  showModal("Simpan Hasil Gambar", form);

  // Handle form submit
  $("#draw-data-form").on("submit", function (e) {
    e.preventDefault();

    $.ajax({
      url: "/map/draw_save",
      type: "POST",
      data: {
        geometry: JSON.stringify(geometry),
        type: layer.toGeoJSON().geometry.type,
        kategori_id: $('[name="kategori_id"]').val(),
        dn_value: $('[name="dn_value"]').val(),
      },
      success: function (response) {
        if (response.status === "success") {
          alert("Data berhasil disimpan!");
          location.reload();
        }
      },
    });
  });
}
```

---

## API Endpoints

### 1. **Authentication Endpoints**

| Method | Endpoint                | Description            | Auth |
| ------ | ----------------------- | ---------------------- | ---- |
| POST   | `/auth/login`           | Login user             | ❌   |
| POST   | `/auth/logout`          | Logout user            | ✅   |
| POST   | `/auth/register`        | Register user baru     | ❌   |
| POST   | `/auth/refresh-token`   | Refresh JWT token      | ✅   |
| POST   | `/auth/forgot-password` | Request password reset | ❌   |

### 2. **Data Management Endpoints**

| Method | Endpoint               | Description                   | Auth |
| ------ | ---------------------- | ----------------------------- | ---- |
| GET    | `/data/list`           | Get semua data WS             | ✅   |
| GET    | `/data/detail/:id`     | Get detail data               | ✅   |
| POST   | `/data/create`         | Create data baru              | ✅   |
| PUT    | `/data/update/:id`     | Update data                   | ✅   |
| DELETE | `/data/delete/:id`     | Delete data                   | ✅   |
| GET    | `/data/geojson/:ws_id` | Get data dalam format GeoJSON | ✅   |

### 3. **Upload Endpoints**

| Method | Endpoint                    | Description             | Auth |
| ------ | --------------------------- | ----------------------- | ---- |
| POST   | `/upload/process`           | Upload & import GeoJSON | ✅   |
| GET    | `/upload/history`           | Get upload history      | ✅   |
| GET    | `/upload/status/:upload_id` | Get upload status       | ✅   |

### 4. **Map Endpoints**

| Method | Endpoint         | Description           | Auth |
| ------ | ---------------- | --------------------- | ---- |
| GET    | `/map`           | View peta             | ✅   |
| GET    | `/map/:ws_id`    | View peta WS tertentu | ✅   |
| POST   | `/map/draw_save` | Save hasil drawing    | ✅   |

### 5. **Master Data Endpoints**

| Method | Endpoint               | Description         | Auth |
| ------ | ---------------------- | ------------------- | ---- |
| GET    | `/api/wilayah-sungai`  | Get list WS         | ✅   |
| GET    | `/api/kategori-kritis` | Get kategori kritis | ✅   |
| GET    | `/api/jenis-vegetasi`  | Get jenis vegetasi  | ✅   |

### 6. **Export Endpoints**

| Method | Endpoint                 | Description            | Auth |
| ------ | ------------------------ | ---------------------- | ---- |
| GET    | `/export/geojson/:ws_id` | Export data as GeoJSON | ✅   |
| GET    | `/export/csv/:ws_id`     | Export data as CSV     | ✅   |
| GET    | `/export/pdf/:ws_id`     | Export report as PDF   | ✅   |

---

### Example API Response Format

```json
{
  "status": "success",
  "message": "Data retrieved successfully",
  "data": {
    "lahan_id": 1,
    "ws_id": 1,
    "kategori_id": 3,
    "dn_value": 150,
    "geometry": {
      "type": "Polygon",
      "coordinates": [
        [
          [110.0, -7.0],
          [110.5, -7.0],
          [110.5, -7.5],
          [110.0, -7.5],
          [110.0, -7.0]
        ]
      ]
    },
    "created_date": "2025-12-29T10:30:00Z",
    "created_by": "user123"
  },
  "timestamp": "2025-12-29T10:30:45Z"
}
```

---

## Installation & Setup

### 1. **Prerequisites**

- PHP 7.4+
- Apache/Nginx
- Oracle 19c (atau Oracle XE 21c)
- Git
- Composer (optional)
- Node.js (optional, untuk asset compilation)

### 2. **Database Setup**

```bash
# Connect ke Oracle
sqlplus sys as sysdba

# Create user
CREATE USER lahankritis IDENTIFIED BY lahankritis_2025;
GRANT CREATE SESSION, CREATE TABLE, CREATE SEQUENCE TO lahankritis;
GRANT UNLIMITED TABLESPACE TO lahankritis;

# Enable Spatial
CREATE USER mdsys IDENTIFIED BY password;
GRANT CREATE SESSION TO mdsys;
-- Run catosm.sql dari Oracle Installation

# Connect sebagai lahankritis user
ALTER SESSION SET CURRENT_SCHEMA=lahankritis;

# Run migration scripts (masuk ke folder ini)
@001_create_user_table.sql
@002_create_wilayah_sungai_table.sql
@003_create_lahan_kritis_table.sql
-- dst...
```

### 3. **CI3 Setup**

```bash
# Clone repository
git clone <repo-url> lahankritis-ci3
cd lahankritis-ci3

# Install dependencies (jika ada)
composer install

# Setup konfigurasi
cp application/config/database.php.example application/config/database.php
# Edit database.php dengan credential Oracle
```

### 4. **Database Configuration**

Edit `application/config/database.php`:

```php
$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost:1521',
    'username' => 'lahankritis',
    'password' => 'lahankritis_2025',
    'database' => 'ORCL', // SID Oracle
    'dbdriver' => 'oci8', // atau 'oracle'
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8',
    'dbcollat' => '',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);
```

### 5. **Virtual Host Setup**

Edit host file:

```
# Windows: C:\Windows\System32\drivers\etc\hosts
# Linux/Mac: /etc/hosts

127.0.0.1 lahankritis.test
```

Edit Apache vhost (atau Nginx config):

```apache
<VirtualHost *:80>
    ServerName lahankritis.test
    DocumentRoot "d:/laragon/www/lahankritis-ci3"

    <Directory "d:/laragon/www/lahankritis-ci3">
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog "logs/lahankritis.test-error.log"
    CustomLog "logs/lahankritis.test-access.log" common
</VirtualHost>
```

### 6. **Asset Setup**

```bash
# Copy frontend assets ke CI3
cp -r css assets/css/
cp -r js assets/js/
cp -r images assets/images/

# Create upload directory
mkdir -p assets/uploads
chmod 775 assets/uploads
```

### 7. **Test Installation**

```bash
# Start server
# Jika menggunakan Laragon, cukup aktifkan via GUI

# Test URL
http://lahankritis.test
# Should redirect ke login page
```

---

## Development Workflow

### 1. **Development Checklist**

- [ ] Database migrations dijalankan
- [ ] Virtual host dikonfigurasi
- [ ] Assets dikopikan
- [ ] Session & database config OK
- [ ] JWT secret key di-generate
- [ ] Audit logging diaktifkan
- [ ] Error handling dikonfigurasi

### 2. **GIT Workflow**

```bash
# Setup repository
git init
git add .
git commit -m "Initial commit: CI3 + Oracle setup"

# Create branches
git checkout -b feature/user-auth
git checkout -b feature/import-geojson
git checkout -b feature/drawing-tools

# Commit & push
git add <file>
git commit -m "feat: implement user authentication"
git push origin feature/user-auth

# Create pull request & review sebelum merge ke main
```

### 3. **Development Tips**

**Debugging Oracle Queries:**

```php
$this->db->db_debug = TRUE;
$query = $this->db->get('tbl_user');
echo $this->db->last_query(); // Print SQL query
```

**Testing Spatial Queries:**

```sql
-- Test spatial index
SELECT * FROM tbl_lahan_kritis
WHERE SDO_WITHIN_DISTANCE(
    geometry,
    SDO_GEOMETRY(2001, 4326, SDO_POINT_TYPE(110.0, -7.0), NULL, NULL),
    'distance=5 unit=km'
) = 'TRUE';
```

**Logging:**

```php
log_message('error', 'Error message: ' . $error);
log_message('info', 'User ' . $user_id . ' logged in');
```

---

## Folder Structure Final

```
lahankritis-ci3/
├── application/
│   ├── config/
│   │   ├── config.php
│   │   ├── database.php          ← Edit dengan Oracle config
│   │   ├── autoload.php
│   │   └── routes.php            ← Setup routes
│   ├── controllers/
│   │   ├── Home.php
│   │   ├── Auth.php              ← User login/logout
│   │   ├── Map.php               ← Map & drawing
│   │   ├── Data.php              ← CRUD operations
│   │   ├── Upload.php            ← GeoJSON upload
│   │   └── Export.php            ← Export data
│   ├── models/
│   │   ├── User_model.php
│   │   ├── Wilayah_sungai_model.php
│   │   ├── Lahan_kritis_model.php
│   │   ├── Real_solo_model.php
│   │   ├── Konservasi_model.php
│   │   ├── Upload_geojson_model.php
│   │   └── Audit_log_model.php
│   ├── views/
│   │   ├── login.php             ← Login form
│   │   ├── map.php               ← Map view
│   │   ├── data_list.php         ← Data list/table
│   │   ├── data_form.php         ← Form CRUD
│   │   ├── import_geojson.php    ← Upload form
│   │   └── header.php / footer.php
│   ├── libraries/
│   │   ├── Auth_lib.php          ← JWT & session
│   │   ├── Geojson_lib.php       ← GeoJSON processing
│   │   ├── Spatial_lib.php       ← Spatial functions
│   │   └── Upload_lib.php        ← File handling
│   └── migrations/
│       ├── 001_create_user_table.php
│       ├── 002_create_wilayah_sungai_table.php
│       ├── 003_create_lahan_kritis_table.php
│       ├── 004_create_real_solo_table.php
│       ├── 005_create_konservasi_table.php
│       ├── 006_create_upload_geojson_table.php
│       ├── 007_create_audit_log_table.php
│       └── 008_create_indexes.php
├── assets/
│   ├── css/
│   │   ├── leaflet.css
│   │   ├── style.css
│   │   └── ...
│   ├── js/
│   │   ├── leaflet.js
│   │   ├── draw-tools.js         ← Leaflet Draw
│   │   ├── map-script.js
│   │   └── ...
│   ├── uploads/                  ← GeoJSON uploads
│   └── images/
├── system/
│   └── (CodeIgniter core - jangan dimodifikasi)
├── docs/
│   ├── MIGRASI-DATABASE-AUTHENTICATION.md ← File ini
│   ├── API-REFERENCE.md
│   ├── DATABASE-SCHEMA.md
│   └── INSTALLATION.md
└── README.md
```

---

## Troubleshooting

### Problem: OCI8 Extension not loaded

```bash
# Windows: Add ke php.ini
extension=php_oci8.dll

# Linux:
sudo apt-get install php-oci8
sudo phpenmod oci8
```

### Problem: Spatial Index Error

```sql
-- Ensure Spatial Metadata initialized
EXECUTE mdsys.sdo_util.initialize_metadata_table;
```

### Problem: Login loop

- Check `tbl_user` table exist
- Verify password hashing (gunakan password_hash() dari PHP)
- Check session driver configuration

### Problem: GeoJSON tidak terparse

- Validate GeoJSON format di https://geojson.io
- Check coordinate system (harus EPSG:4326 = lon,lat)
- Verify file encoding (UTF-8)

---

## Next Steps

1. **Phase 1**: Setup database & basic CRUD
2. **Phase 2**: Implement user authentication & roles
3. **Phase 3**: GeoJSON upload & processing
4. **Phase 4**: Drawing tools integration
5. **Phase 5**: Export & reporting features
6. **Phase 6**: Testing & optimization
7. **Phase 7**: Deployment to production

---

## References

- [CodeIgniter 3 Documentation](https://codeigniter.com/user_guide/index.html)
- [Oracle Spatial Documentation](https://docs.oracle.com/en/database/oracle/oracle-database/19/spapi/)
- [Leaflet.js Documentation](https://leafletjs.com/reference.html)
- [Leaflet Draw](https://github.com/Leaflet/Leaflet.draw)
- [GeoJSON Specification](https://tools.ietf.org/html/rfc7946)

---

**Last Updated**: December 29, 2025  
**Version**: 1.0  
**Status**: Dokumentasi Lengkap
