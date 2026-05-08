<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Crochet Shop</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fdfaf7;
            margin: 0;
            color: #444;
        }

        .navbar {
            background-color: #ffffff;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #d4a373;
            text-decoration: none;
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .hero-section {
            text-align: center;
            margin-bottom: 50px;
        }

        .hero-section h1 {
            font-size: 32px;
            color: #333;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #f0e6dd;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .product-image {
            width: 100%;
            height: 200px;
            background-color: #f9f9f9;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
            text-align: center;
        }

        .product-name {
            font-size: 18px;
            font-weight: 600;
            margin: 0 0 10px 0;
            color: #333;
        }

        .product-price {
            font-size: 20px;
            color: #d4a373;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .btn-buy {
            background-color: #d4a373;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-buy:hover {
            background-color: #bc8a5f;
        }

        .logout-btn {
            background: none;
            border: 1px solid #ddd;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            color: #666;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: #f5f5f5;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
            border: 1px solid #c3e6cb;
        }

        /* --- NEW STYLES FOR THE TOGGLE BUTTON --- */
        .custom-order-wrapper {
            text-align: center;
            margin-top: 50px;
            margin-bottom: 50px;
        }

        .btn-outline {
            background-color: transparent;
            color: #d4a373;
            padding: 12px 30px;
            border-radius: 25px;
            border: 2px solid #d4a373;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-outline:hover {
            background-color: #d4a373;
            color: white;
        }

        #customOrderForm {
            display: none; /* Hidden by default */
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #f0e6dd;
            margin-top: 20px;
            text-align: left;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="#" class="logo">🧶 CrochetStore</a>
        <div class="user-actions">
            <span>Hi, <strong>{{ Auth::user()->name }}</strong></span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="hero-section">
            <h1>Handmade with Love</h1>
            <p>Browse our collection of unique crochet creations.</p>
        </div>

        <div class="product-grid">
            @isset($products)
                @foreach($products as $product)
                <div class="product-card">
                    @if($product->image)
                        <img src="/images/{{ $product->image }}" class="product-image" alt="{{ $product->name }}">
                    @else
                        <div class="product-image" style="display:flex; align-items:center; justify-content:center; color:#ccc;">No Image</div>
                    @endif
                    <div class="product-info">
                        <h3 class="product-name">{{ $product->name }}</h3>
                        <div class="product-price">₱ {{ number_format($product->price, 2) }}</div>
                        
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-buy" style="width: 100%;">Add to Cart 🛒</button>
                        </form>
                    </div>
                </div>
                @endforeach
            @else
                <p style="grid-column: 1/-1; text-align: center; color: #999;">The shop is empty right now. Check back later!</p>
            @endisset
        </div>

        <div class="custom-order-wrapper">
            <button type="button" class="btn-outline" onclick="toggleCustomForm()">✨ Request a Custom Order</button>

            <div id="customOrderForm">
                <h2 style="text-align: center; color: #d4a373; margin-top: 0;">Tell us what to create</h2>
                <p style="text-align: center; color: #777; margin-bottom: 30px;">Describe your dream crochet item and we will get back to you.</p>
                
                <form action="{{ route('custom.request') }}" method="POST" style="max-width: 600px; margin: 0 auto;">
                    @csrf
                    <label style="font-weight: 600;">Item Name</label>
                    <input type="text" name="item_name" class="form-control" placeholder="e.g. Custom Amigurumi Dog" required>

                    <label style="font-weight: 600;">Requirements (Size, Color, Pattern)</label>
                    <textarea name="requirements" class="form-control" style="height: 120px;" placeholder="I want a 5-inch tall husky amigurumi with blue eyes..." required></textarea>

                    <button type="submit" class="btn-buy" style="width: 100%; padding: 15px;">Send Inquiry</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleCustomForm() {
            var form = document.getElementById("customOrderForm");
            if (form.style.display === "none" || form.style.display === "") {
                form.style.display = "block";
                form.scrollIntoView({ behavior: 'smooth' });
            } else {
                form.style.display = "none";
            }
        }
    </script>

</body>
</html>