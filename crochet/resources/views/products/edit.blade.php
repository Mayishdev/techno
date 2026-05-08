<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .form-container {
            background-color: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
        }

        h1 {
            margin-top: 0;
            color: #333;
            font-size: 24px;
            text-align: center;
            margin-bottom: 25px;
        }

   
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
        }

   
        .current-image-preview {
            margin-bottom: 15px;
            text-align: center;
        }

        .current-image-preview img {
            border-radius: 8px;
            border: 1px solid #ddd;
            max-width: 100px;
        }

        .btn-update {
            width: 100%;
            background-color: #4A90E2;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-update:hover {
            background-color: #357ABD;
        }

        .btn-back {
            display: block;
            text-align: center;
            text-decoration: none;
            color: #777;
            font-size: 14px;
            margin-top: 15px;
        }

        .error-alert {
            background-color: #fde8e8;
            color: #c81e1e;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h1>Edit Product</h1>

        @if ($errors->any())
            <div class="error-alert">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Product Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}">

            <label>Description</label>
            <textarea name="description" rows="3">{{ old('description', $product->description) }}</textarea>

            <label>Price ($)</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}">

            <label>Product Image (Leave blank to keep cnurrent)</label>
            
            @if($product->image)
                <div class="current-image-preview">
                    <p style="font-size: 12px; color: #888;">Current Image:</p>
                    <img src="/images/{{ $product->image }}" alt="Current Image">
                </div>
            @endif

            <input type="file" name="image" accept="image/*">

            <button type="submit" class="btn-update">Update Product</button>
        </form>

        <a href="{{ route('shop.dashboard') }}" class="btn-back">← Cancel and Go Back</a>
    </div>

</body>
</html>