// =======================================
// EVO MARKET - SESI 5
// Developed by Yusuf Hanafiah
// =======================================

// Nomor WhatsApp utama
const whatsappNumber = "6281268649992";

// 30 Data Produk
const products = [

    // KUE KERING MAREND

    {
        id: 1,
        name: "Nastar Klasik",
        description: "Kue nastar Marend, toples 600 ml. Ready 20 Desember 2026.",
        category: "Kue Kering Marend",
        image: "images/nastar.jpg",
        price: 80000
    },
    {
        id: 2,
        name: "Skippy Cookies",
        description: "Kue kacang Marend, toples 600 ml. Ready 20 Desember 2026.",
        category: "Kue Kering Marend",
        image: "images/skippy.jpg",
        price: 70000
    },
    {
        id: 3,
        name: "Afghan Cookies",
        description: "Kue cokelat Marend, toples 600 ml. Ready 20 Desember 2026.",
        category: "Kue Kering Marend",
        image: "images/afghan.jpg",
        price: 85000
    },
    {
        id: 4,
        name: "Red Velvet Choco Blossom",
        description: "Kue red velvet Marend, toples 600 ml. Ready 20 Desember 2026.",
        category: "Kue Kering Marend",
        image: "images/red-velvet.jpg",
        price: 75000
    },

    // ICE CREAM CONE

    {
        id: 5,
        name: "Ice Cream Vanilla",
        description: "Es krim cone rasa vanilla.",
        category: "Ice Cream Cone",
        image: "images/ice-vanilla.jpg",
        price: 5000
    },
    {
        id: 6,
        name: "Ice Cream Chocolate",
        description: "Es krim cone rasa cokelat.",
        category: "Ice Cream Cone",
        image: "images/ice-chocolate.jpg",
        price: 5000
    },
    {
        id: 7,
        name: "Ice Cream Strawberry",
        description: "Es krim cone rasa stroberi.",
        category: "Ice Cream Cone",
        image: "images/ice-strawberry.jpg",
        price: 5000
    },
{
    id: 31,
    name: "Ice Cream Mix Vanilla Matcha",
    description: "Perpaduan es krim vanilla dan matcha yang lembut dan creamy.",
    category: "Ice Cream Cone",
    image: "images/ice-vanilla-matcha.jpg",
    price: 10000
},
    // SMOOTHIES

    {
        id: 8,
        name: "Mango Smoothies",
        description: "Minuman mangga dengan tekstur lembut.",
        category: "Smoothies",
        image: "images/smoothies-mango.jpg",
        price: 20000
    },
    {
        id: 9,
        name: "Strawberry Smoothies",
        description: "Smoothies stroberi yang menyegarkan.",
        category: "Smoothies",
        image: "images/smoothies-strawberry.jpg",
        price: 22000
    },
    {
        id: 10,
        name: "Avocado Smoothies",
        description: "Smoothies alpukat dengan tekstur creamy.",
        category: "Smoothies",
        image: "images/smoothies-avocado.jpg",
        price: 20000
    },

    // ANEKA JUS BUAH

    {
        id: 11,
        name: "Jus Jeruk",
        description: "Minuman jus buah jeruk.",
        category: "Aneka Jus Buah",
        image: "images/jus-jeruk.jpg",
        price: 12000
    },
    {
        id: 12,
        name: "Jus Mangga",
        description: "Jus mangga dengan rasa manis.",
        category: "Aneka Jus Buah",
        image: "images/jus-mangga.jpg",
        price: 15000
    },
    {
        id: 13,
        name: "Jus Alpukat",
        description: "Jus alpukat dengan tekstur lembut.",
        category: "Aneka Jus Buah",
        image: "images/jus-alpukat.jpg",
        price: 15000
    },
    {
        id: 14,
        name: "Jus Jambu",
        description: "Minuman jus jambu merah.",
        category: "Aneka Jus Buah",
        image: "images/jus-jambu.jpg",
        price: 12000
    },
    {
        id: 15,
        name: "Jus Semangka",
        description: "Jus semangka yang menyegarkan.",
        category: "Aneka Jus Buah",
        image: "images/jus-semangka.jpg",
        price: 12000
    },

    // KOPI DAN TEH

    {
        id: 16,
        name: "Kopi Hitam",
        description: "Black Coffee dengan aroma khas.",
        category: "Kopi & Teh",
        image: "images/kopi-hitam.jpg",
        price: 8000
    },
    {
        id: 17,
        name: "Kopi Susu",
        description: "Perpaduan kopi dan susu.",
        category: "Kopi & Teh",
        image: "images/kopi-susu.jpg",
        price: 12000
    },
    {
        id: 18,
        name: "Thai Tea",
        description: "Teh Thailand dengan susu.",
        category: "Kopi & Teh",
        image: "images/thai-tea.jpg",
        price: 15000
    },
    {
    id: 19,
    name: "Teh Manis Dingin",
    description: "Teh manis dingin menyegarkan.",
    category: "Kopi & Teh",
    image: "images/es-teh.jpg",
    price: 7000
},
    {
        id: 20,
        name: "Teh Manis Panas",
        description: "Teh manis yang disajikan hangat.",
        category: "Kopi & Teh",
        image: "images/teh-panas.jpg",
        price: 6000
    },

    // MAKANAN SIAP SAJI

    {
        id: 21,
        name: "Roti Bakar Cokelat",
        description: "Roti bakar dengan isian cokelat.",
        category: "Makanan Siap Saji",
        image: "images/roti-bakar.jpg",
        price: 15000
    },
    {
        id: 22,
        name: "Dimsum",
        description: "Dimsum kukus dengan saus.",
        category: "Makanan Siap Saji",
        image: "images/dimsum.jpg",
        price: 20000
    },
    {
        id: 23,
        name: "Chicken Bento",
        description: "Paket nasi dengan lauk ayam.",
        category: "Makanan Siap Saji",
        image: "images/bento.jpg",
        price: 25000
    },
   {
    id: 24,
    name: "Mie Rebus Telur",
    description: "Mie rebus hangat dengan tambahan telur.",
    category: "Makanan Siap Saji",
    image: "images/mie-rebus-telur.jpg",
    price: 16000
},


    // MAKANAN RINGAN

    {
        id: 26,
        name: "Oreo",
        description: "Biskuit cokelat dengan krim.",
        category: "Makanan Ringan",
        image: "images/oreo.jpg",
        price: 10000
    },
    {
        id: 27,
        name: "Good Time",
        description: "Cookies dengan choco chips.",
        category: "Makanan Ringan",
        image: "images/good-time.jpg",
        price: 10000
    },
{
    id: 28,
    name: "Air Mineral Botol 330 ml",
    description: "Air mineral kemasan botol 330 ml.",
    category: "Air Mineral",
    image: "images/air-mineral.jpg",
    price: 5000
},    {
        id: 29,
        name: "Keripik Kentang",
        description: "Camilan keripik kentang renyah.",
        category: "Makanan Ringan",
        image: "images/keripik.jpg",
        price: 12000
    },
    {
        id: 30,
        name: "Cokelat Bar",
        description: "Camilan cokelat manis.",
        category: "Makanan Ringan",
        image: "images/cokelat.jpg",
        price: 10000
    }
];

// =======================================
// PENGATURAN PAGINATION
// =======================================

let currentPage = 1;
const productsPerPage = 10;

// Mengambil elemen HTML

const productList = document.getElementById("productList");
const productCount = document.getElementById("productCount");
const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");
const sortPrice = document.getElementById("sortPrice");
const pagination = document.getElementById("pagination");

// Format harga Rupiah

function formatRupiah(price) {
    return "Rp" + price.toLocaleString("id-ID");
}

// =======================================
// PENCARIAN, FILTER DAN SORTING
// =======================================

function getFilteredProducts() {

    const keyword = searchInput.value.toLowerCase().trim();
    const category = categoryFilter.value;
    const sorting = sortPrice.value;

    let result = products.filter(product => {

        const matchSearch =
            product.name.toLowerCase().includes(keyword) ||
            product.description.toLowerCase().includes(keyword);

        const matchCategory =
            category === "all" ||
            product.category === category;

        return matchSearch && matchCategory;
    });

    // Harga termurah ke termahal

    if (sorting === "asc") {
        result.sort((a, b) => a.price - b.price);
    }

    // Harga termahal ke termurah

    if (sorting === "desc") {
        result.sort((a, b) => b.price - a.price);
    }

    return result;
}

// =======================================
// MENAMPILKAN PRODUK
// =======================================

function displayProducts() {

    const filteredProducts = getFilteredProducts();

    const totalPages = Math.ceil(
        filteredProducts.length / productsPerPage
    );

    currentPage = Math.min(
        currentPage,
        Math.max(1, totalPages)
    );

    const start = (currentPage - 1) * productsPerPage;
    const end = start + productsPerPage;

    const displayedProducts = filteredProducts.slice(start, end);

    productList.innerHTML = "";

    productCount.textContent = filteredProducts.length
        ? `Menampilkan ${start + 1}-${Math.min(end, filteredProducts.length)} dari ${filteredProducts.length} produk`
        : "0 produk ditemukan";

    // Jika produk tidak ditemukan

    if (displayedProducts.length === 0) {

        productList.innerHTML = `
            <div class="col-12 w-100 empty-state">
                <i class="bi bi-search fs-1"></i>
                <h4>Produk tidak ditemukan</h4>
                <p>Coba kata kunci atau kategori lainnya.</p>
            </div>
        `;

        pagination.innerHTML = "";
        return;
    }

    // Membuat kartu produk

    displayedProducts.forEach(product => {

        const message = `
Halo Evo Market, saya ingin memesan:

Produk: ${product.name}
Harga: ${formatRupiah(product.price)}
Jumlah: 1

Mohon informasi ketersediaannya.
Terima kasih.
        `.trim();

        const whatsappLink =
            `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

        productList.innerHTML += `
            <div class="col">
                <div class="card product-card">

                    <img
                        src="${product.image}"
                        class="card-img-top product-image"
                        alt="${product.name}"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='images/placeholder.svg';"
                    >

                    <div class="card-body">

                        <span class="product-category">
                            ${product.category}
                        </span>

                        <h5 class="card-title">
                            ${product.name}
                        </h5>

                        <p class="card-text">
                            ${product.description}
                        </p>

                        <p class="product-price">
                            ${formatRupiah(product.price)}
                        </p>

                        <a
                            href="${whatsappLink}"
                            class="btn btn-whatsapp"
                            target="_blank"
                            rel="noopener"
                        >
                            <i class="bi bi-whatsapp"></i>
                            Pesan WhatsApp
                        </a>

                    </div>
                </div>
            </div>
        `;
    });

    displayPagination(totalPages);
}

// =======================================
// MEMBUAT PAGINATION
// =======================================

function displayPagination(totalPages) {

    pagination.innerHTML = "";

    if (totalPages <= 1) return;

    function addPage(label, page, disabled, active) {

        const item = document.createElement("li");

        item.className =
            "page-item" +
            (disabled ? " disabled" : "") +
            (active ? " active" : "");

        const button = document.createElement("button");

        button.type = "button";
        button.className = "page-link";
        button.textContent = label;
        button.disabled = disabled;

        if (active) {
            button.setAttribute("aria-current", "page");
        }

        button.addEventListener("click", () => {
            changePage(page);
        });

        item.appendChild(button);
        pagination.appendChild(item);
    }

    addPage("«", currentPage - 1, currentPage === 1, false);

    for (let i = 1; i <= totalPages; i++) {
        addPage(i, i, false, currentPage === i);
    }

    addPage("»", currentPage + 1, currentPage === totalPages, false);
}

// Mengganti halaman

function changePage(page) {

    const totalPages = Math.ceil(
        getFilteredProducts().length / productsPerPage
    );

    if (page < 1 || page > totalPages) return;

    currentPage = page;

    displayProducts();

    document.getElementById("katalog").scrollIntoView({
        behavior: "smooth"
    });
}

// =======================================
// EVENT LISTENER
// =======================================

searchInput.addEventListener("input", () => {
    currentPage = 1;
    displayProducts();
});

categoryFilter.addEventListener("change", () => {
    currentPage = 1;
    displayProducts();
});

sortPrice.addEventListener("change", () => {
    currentPage = 1;
    displayProducts();
});

// Menampilkan produk saat website dibuka

displayProducts();