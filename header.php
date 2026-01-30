<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Blue Center Rafli - Toko Peralatan Gaming Terlengkap</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0057e7;
            --primary-dark: #003cb3;
            --secondary: #ffffff;
            --gray: #e6e6e6;
            --gray-dark: #a0a0a0;
            --dark: #111;
            --success: #00b050;
            --danger: #e74c3c;
            --shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Segoe UI", Tahoma, sans-serif; background: var(--secondary); color: var(--dark); line-height: 1.6; }
        
        header { 
            background: linear-gradient(135deg, var(--primary), var(--primary-dark)); 
            padding: 15px; text-align: center; color: white; font-size: 28px; font-weight: bold; 
        }
        
        nav { 
            display: flex; justify-content: center; gap: 15px; background: #cfe2ff; 
            padding: 10px; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
        }
        
        nav button { 
            background: var(--primary); border: none; padding: 10px 18px; border-radius: 8px; 
            cursor: pointer; color: white; font-size: 16px; transition: 0.3s; display: flex; align-items: center; gap: 8px; 
        }
        
        nav button:hover, nav button.active { background: var(--primary-dark); transform: translateY(-2px); }
        
        /* Tambahkan sisa CSS original Anda di sini agar tampilan tetap konsisten */
        .page { display: none; padding: 20px; animation: fadeIn 0.4s; max-width: 1200px; margin: 0 auto; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .products { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 25px; }
        /* ... (CSS lainnya) ... */
    </style>
</head>
<body>

<header>
    <i class="fas fa-gamepad"></i> Gaming Center Azefa
</header>

<nav>
    <button id="produkBtn" onclick="openPage('produk')" class="active">
        <i class="fas fa-store"></i> Produk
    </button>
    <button id="keranjangBtn" onclick="openPage('keranjang')">
        <i class="fas fa-shopping-cart"></i> Keranjang
    </button>
    <button id="checkoutBtn" onclick="openPage('checkout')">
        <i class="fas fa-credit-card"></i> Checkout
    </button>
</nav>