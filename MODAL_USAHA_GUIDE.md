# Sistem Modal Usaha

Sistem modal usaha ini dirancang untuk mengelola modal awal usaha sebesar 5 juta dengan pembatasan pengeluaran dan pembelian bahan baku.

## Fitur Utama

### 1. Modal Awal
- **Jumlah Modal**: Rp 5.000.000
- **Status**: Active
- **Sisa Modal**: Terhitung otomatis (Modal Awal - Total Pengeluaran - Total Pembelian)

### 2. Pembatasan 3 Bulan
- **Pengeluaran**: Maksimal Rp 60 per 3 bulan
- **Pembelian Bahan**: Maksimal Rp 60 per 3 bulan
- **Bahan Baku**: Maksimal 40 item
- **Menu Makanan**: Maksimal 40 item

### 3. Pengurangan Otomatis
Setiap kali menambah pengeluaran atau pembelian bahan, modal akan berkurang secara otomatis.

## Cara Penggunaan

### Akses ke Modal Usaha
1. Login sebagai **Owner** atau **Manajer**
2. Klik menu **Modal Usaha** di dashboard atau sidebar

### Menambah Pengeluaran
1. Klik tombol **"Tambah Pengeluaran"**
2. Isi form:
   - **Jumlah**: Nominal pengeluaran
   - **Keterangan**: Deskripsi pengeluaran
   - **Tipe**: Operasional/Darurat/Investasi
   - **Tanggal**: Tanggal pengeluaran
3. Klik **Simpan**

### Membeli Bahan Baku
1. Klik tombol **"Beli Bahan Baku"**
2. Isi form:
   - **Bahan Baku**: Pilih dari dropdown
   - **Jumlah**: Quantity pembelian
   - **Harga Satuan**: Harga per unit
   - **Supplier**: Nama supplier (opsional)
   - **Keterangan**: Catatan tambahan (opsional)
   - **Tanggal**: Tanggal pembelian
3. Klik **Simpan**

### Monitoring
- **Dashboard**: Menampilkan statistik modal, sisa modal, dan limit 3 bulan
- **Riwayat Pengeluaran**: Daftar semua pengeluaran dengan filter
- **Riwayat Pembelian**: Daftar semua pembelian bahan dengan filter

## Validasi Sistem

### Batasan Modal
- Modal tidak bisa negatif
- Sisa modal harus mencukupi untuk transaksi

### Batasan 3 Bulan
- Total pengeluaran 3 bulan tidak boleh melebihi Rp 60
- Total pembelian 3 bulan tidak boleh melebihi Rp 60
- Sistem akan menolak transaksi yang melebihi batas

### Update Stok Otomatis
Ketika membeli bahan baku:
- Stok bahan bertambah secara otomatis
- Modal bahan tercatat di tabel bahan_baku
- Harga modal satuan dihitung ulang

## Akses Role

### Owner
- Full access ke semua fitur modal usaha
- View dan edit modal
- Tambah pengeluaran dan pembelian

### Manajer
- Full access ke semua fitur modal usaha
- View dan edit modal
- Tambah pengeluaran dan pembelian

### Kasir & Admin
- Tidak memiliki akses ke modal usaha

## Integrasi dengan Sistem Lain

### Bahan Baku
- Modal tercatat di kolom `modal_bahan`
- Harga modal satuan dihitung otomatis
- Stok bertambah saat pembelian

### Menu
- Modal tercatat di kolom `modal_menu`
- Dapat digunakan untuk tracking modal per menu

### Keuangan
- Pengeluaran modal terintegrasi dengan laporan keuangan
- Pembagian laba dapat menggunakan modal bahan

## Tips Penggunaan

1. **Monitor Limit 3 Bulan**: Perhatikan progress bar untuk menghindari melebihi batas
2. **Plan Pembelian**: Rencanakan pembelian bahan agar tidak melebihi limit
3. **Kategorikan Pengeluaran**: Gunakan tipe yang tepat untuk tracking yang baik
4. **Regular Check**: Cek dashboard secara berkala untuk monitoring modal

## Troubleshooting

### Error "Sisa modal tidak mencukupi"
- Pastikan modal awal cukup untuk transaksi
- Cek riwayat pengeluaran dan pembelian

### Error "Melebihi batas 3 bulan"
- Tunggu hingga periode 3 bulan selesai
- Atur ulang jadwal pembelian/pengeluaran

### Stok tidak bertambah
- Pastikan memilih bahan baku yang benar
- Check log pembelian untuk verifikasi
