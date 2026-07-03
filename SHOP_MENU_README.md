# Update Menu Android Style + Modul Shop

Patch ini menambahkan:

1. Dashboard dengan menu ikon seperti launcher Android.
2. Kolom pencarian menu di dashboard.
3. Halaman pendukung shop:
   - Sales Order / SO
   - Invoice
   - Produk
   - Customer
   - Supplier
   - Pembayaran
   - Stok Barang
   - Laporan
   - Data Staff
   - Input Staff
4. Controller `ShopController` sebagai starter modul.
5. View reusable untuk list dan form input modul shop.
6. Penyimpanan awal ke tabel umum `shop_entries`.

## Route baru

- `/shop/sales-orders`
- `/shop/invoices`
- `/shop/products`
- `/shop/customers`
- `/shop/suppliers`
- `/shop/payments`
- `/shop/stocks`
- `/shop/reports`

Shortcut route:

- `/sales-orders`
- `/invoices`
- `/products`
- `/customers`
- `/suppliers`
- `/payments`
- `/stocks`
- `/reports`

## Catatan

Halaman shop yang ditambahkan adalah starter UI dengan penyimpanan awal ke tabel `shop_entries`. Struktur ini fleksibel untuk tahap awal. Untuk produksi, data bisa dipecah lagi menjadi tabel khusus seperti `sales_orders`, `sales_order_items`, `invoices`, `invoice_items`, `products`, `customers`, `payments`, dan `stock_movements`.
