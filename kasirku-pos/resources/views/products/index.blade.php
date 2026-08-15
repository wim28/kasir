<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products - KasirKu</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
</head>

<body>

<div class="app">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                <i class="fa-solid fa-store"></i>
            </div>

            <h2>KasirKu</h2>
            <span>Professional POS</span>

        </div>


        <div class="sidebar-menu">

            <a href="{{ route('dashboard') }}" class="menu-item">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-cash-register"></i>
                <span>POS</span>
            </a>

            <a href="{{ route('products.index') }}" class="menu-item active">
                <i class="fa-solid fa-box"></i>
                <span>Products</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-layer-group"></i>
                <span>Categories</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-truck"></i>
                <span>Suppliers</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-warehouse"></i>
                <span>Stock</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-receipt"></i>
                <span>Transactions</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-chart-column"></i>
                <span>Reports</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-users"></i>
                <span>Users</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>

        </div>


        <div class="sidebar-bottom">

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit" class="logout-btn">

                    <i class="fa-solid fa-right-from-bracket"></i>

                    <span>Logout</span>

                </button>

            </form>

        </div>

    </aside>


    {{-- MAIN --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="topbar-left">

                <h3>KasirKu</h3>

                <a href="{{ route('dashboard') }}" class="top-link">
                    Dashboard
                </a>

                <a href="{{ route('products.index') }}"
                   class="top-link active">
                    Products
                </a>

            </div>


            <div class="topbar-right">

                <button class="quick-btn">
                    <i class="fa-solid fa-plus"></i>
                    <span>New Sale</span>
                </button>

                <button class="icon-btn">
                    <i class="fa-regular fa-bell"></i>
                </button>

                <button class="icon-btn">
                    <i class="fa-regular fa-circle-question"></i>
                </button>

            </div>

        </header>


        {{-- CONTENT --}}
        <section class="content products-content">

            <div class="products-header">

                <div>

                    <h1>Products</h1>

                    <p>
                        Kelola produk dan stok barang kamu.
                    </p>

                </div>


                <a href="{{ route('products.create') }}"
                   class="btn-primary">

                    <i class="fa-solid fa-plus"></i>

                    Tambah Produk

                </a>

            </div>


            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))

                <div class="alert-success">

                    <i class="fa-solid fa-circle-check"></i>

                    {{ session('success') }}

                </div>

            @endif


            {{-- SEARCH --}}
            <div class="product-toolbar">

                <div class="product-search">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        placeholder="Cari produk..."
                        id="productSearch"
                    >

                </div>


                <div class="product-filter">

                    <select id="categoryFilter">

                        <option value="">Semua Kategori</option>

                        @foreach ($products->pluck('category')->unique('id') as $category)

                            @if ($category)

                                <option value="{{ $category->name }}">
                                    {{ $category->name }}
                                </option>

                            @endif

                        @endforeach

                    </select>

                </div>

            </div>


            {{-- PRODUCT TABLE --}}
            <div class="products-card">

                <div class="products-card-header">

                    <div>

                        <h3>Daftar Produk</h3>

                        <span>
                            {{ $products->count() }} produk
                        </span>

                    </div>

                </div>


                <div class="products-table-wrapper">

                    <table class="products-table">

                        <thead>

                            <tr>

                                <th>Kode</th>

                                <th>Produk</th>

                                <th>Kategori</th>

                                <th>Harga Beli</th>

                                <th>Harga Jual</th>

                                <th>Stok</th>

                                <th>Status</th>

                                <th>Aksi</th>

                            </tr>

                        </thead>


                        <tbody id="productTableBody">

                            @forelse ($products as $product)

                                <tr
                                    data-category="{{ $product->category?->name }}"
                                >

                                    <td>

                                        <span class="product-code">
                                            {{ $product->code }}
                                        </span>

                                    </td>


                                    <td>

                                        <div class="product-name">

                                            <div class="product-avatar">

                                                <i class="fa-solid fa-box"></i>

                                            </div>

                                            <div>

                                                <strong>
                                                    {{ $product->name }}
                                                </strong>

                                                <small>
                                                    {{ $product->unit }}
                                                </small>

                                            </div>

                                        </div>

                                    </td>


                                    <td>

                                        <span class="category-badge">

                                            {{ $product->category?->name ?? '-' }}

                                        </span>

                                    </td>


                                    <td>

                                        Rp
                                        {{ number_format($product->purchase_price, 0, ',', '.') }}

                                    </td>


                                    <td>

                                        <strong>

                                            Rp
                                            {{ number_format($product->selling_price, 0, ',', '.') }}

                                        </strong>

                                    </td>


                                    <td>

                                        @if ($product->stock <= $product->minimum_stock)

                                            <span class="stock-badge low">
                                                {{ $product->stock }}
                                            </span>

                                        @else

                                            <span class="stock-badge">
                                                {{ $product->stock }}
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        @if ($product->is_active)

                                            <span class="status success">
                                                Aktif
                                            </span>

                                        @else

                                            <span class="status inactive">
                                                Nonaktif
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        <div class="action-buttons">

                                            <a
                                                href="{{ route('products.edit', $product) }}"
                                                class="action-edit"
                                                title="Edit"
                                            >
                                                <i class="fa-solid fa-pen"></i>
                                            </a>


                                            <form
                                                method="POST"
                                                action="{{ route('products.destroy', $product) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                            >

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="action-delete"
                                                    title="Hapus"
                                                >

                                                    <i class="fa-solid fa-trash"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8"
                                        class="empty-product">

                                        <i class="fa-solid fa-box-open"></i>

                                        <p>Belum ada produk.</p>

                                        <a href="{{ route('products.create') }}">
                                            Tambah produk pertama
                                        </a>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</div>


<script>

    const searchInput = document.getElementById('productSearch');
    const categoryFilter = document.getElementById('categoryFilter');
    const rows = document.querySelectorAll('#productTableBody tr');

    function filterProducts() {

        const search = searchInput.value.toLowerCase();
        const category = categoryFilter.value.toLowerCase();

        rows.forEach(row => {

            const text = row.innerText.toLowerCase();
            const rowCategory =
                (row.dataset.category || '').toLowerCase();

            const matchSearch = text.includes(search);

            const matchCategory =
                !category || rowCategory === category;

            row.style.display =
                matchSearch && matchCategory
                    ? ''
                    : 'none';

        });

    }

    searchInput.addEventListener('input', filterProducts);

    categoryFilter.addEventListener('change', filterProducts);

</script>

</body>

</html>