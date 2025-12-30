# Template Penggunaan - main-minimal.php

## Deskripsi

`main-minimal.php` adalah template alternatif dari `main.php` yang menampilkan sidebar yang tersembunyi (hidden) saat pertama kali halaman dimuat. Sidebar dapat ditampilkan dengan mengklik tombol toggle di header.

## Fitur Utama

### 1. **Sidebar Hidden by Default**

- Sidebar disembunyikan saat halaman pertama kali load
- Menghemat ruang layar untuk konten utama
- Cocok untuk mobile/tablet view

### 2. **Toggle Button**

- Tombol menu (hamburger icon) di header untuk menampilkan/menyembunyikan sidebar
- Smooth transition dengan animasi 0.3s
- Icon berubah dari menu ke X saat sidebar dibuka

### 3. **Persistent State**

- Status sidebar disimpan di localStorage
- State akan tetap sama setelah refresh halaman
- Setiap user memiliki preferensi sendiri

### 4. **Auto-Close on Mobile**

- Sidebar otomatis menutup saat menu item diklik (pada layar < 992px)
- Memberikan pengalaman mobile yang lebih baik

## Cara Menggunakan

### Di Controller

```php
public function index()
{
    $user_data = $this->session->userdata();
    $user = (object) [
        'user_id' => $user_data['user_id'] ?? null,
        'username' => $user_data['username'] ?? '',
        'email' => $user_data['email'] ?? '',
        'full_name' => $user_data['full_name'] ?? $user_data['username'] ?? 'User',
        'role_id' => $user_data['role_id'] ?? null
    ];

    $data = [];
    $data['title'] = 'Halaman Judul';
    $data['user'] = $user;
    $data['content'] = 'path/to/view';  // Required

    // Optional: Tambahkan CSS
    $data['css'] = [
        base_url('assets/css/custom.css')
    ];

    // Optional: Tambahkan JS
    $data['js_custom'] = [
        base_url('assets/js/custom.js')
    ];

    // Gunakan main-minimal.php sebagai template
    $this->load->view('templates/main-minimal', $data);
}
```

## Perbedaan dengan main.php

| Fitur            | main.php        | main-minimal.php       |
| ---------------- | --------------- | ---------------------- |
| Sidebar          | Selalu terlihat | Hidden by default      |
| Toggle           | Tidak ada       | Ada (hamburger button) |
| Push content     | Ya              | Tidak (overlay)        |
| Responsive       | Fixed width     | Slide-out overlay      |
| Persistent state | Tidak           | Ya (localStorage)      |

## CSS Classes & IDs

- `#kt_app_sidebar_toggle_btn` - Tombol toggle sidebar
- `.sidebar-hidden` - Class pada body saat sidebar hidden
- `#kt_app_sidebar` - Element sidebar

## JavaScript Events

### Toggle Sidebar

```javascript
var toggleBtn = document.getElementById("kt_app_sidebar_toggle_btn");
toggleBtn.addEventListener("click", function (e) {
	e.preventDefault();
	document.body.classList.toggle("sidebar-hidden");
});
```

### Cek Status Sidebar

```javascript
var isHidden = document.body.classList.contains("sidebar-hidden");
console.log("Sidebar hidden:", isHidden);
```

## Customization

### Mengubah Durasi Animasi

Edit di `<style>` section:

```css
transition: transform 0.3s ease-in-out; /* Ubah 0.3s ke durasi lain */
```

### Mengubah Warna Toggle Button

```css
#kt_app_sidebar_toggle_btn {
	color: #your-color;
}
```

### Mengubah Width Sidebar

Edit di HTML:

```html
data-kt-drawer-width="225px"
<!-- Ubah ke width yang diinginkan -->
```

## Browser Compatibility

- Chrome/Edge: ✅ Full support
- Firefox: ✅ Full support
- Safari: ✅ Full support
- IE11: ⚠️ No localStorage, toggle masih berfungsi

## Tips

1. **Untuk Dashboard/Analytics**: Gunakan `main.php` (sidebar selalu terlihat)
2. **Untuk Form/Data Entry**: Gunakan `main-minimal.php` (sidebar tersembunyi, maksimal konten)
3. **Untuk Mobile-First Design**: Gunakan `main-minimal.php`

## State Management

Sidebar state disimpan di localStorage dengan key: `lahankritis_sidebar_hidden`

- Value: `'true'` (hidden) atau `'false'` (visible)
- Dihapus otomatis saat user logout
