<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add New Product</title>
    <style>
        /* General Reset & Layout */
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

        /* Card Container */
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

        /* Error Messages */
        .error-alert {
            background-color: #fde8e8;
            color: #c81e1e;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* Form Inputs */
        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #4A90E2;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        /* Buttons */
        .btn-save {
            width: 100%;
            background-color: #4A90E2;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s;
            margin-bottom: 10px;
        }

        .btn-save:hover {
            background-color: #357ABD;
        }

        .btn-back {
            display: block;
            text-align: center;
            text-decoration: none;
            color: #777;
            font-size: 14px;
            padding: 10px;
            transition: color 0.2s;
        }

        .btn-back:hover {
            color: #333;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h1>Add New Product</h1>

        @if ($errors->any())
            <div class="error-alert">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" placeholder="e.g. Wireless Mouse" value="{{ old('name') }}">

            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Briefly describe the product">{{ old('description') }}</textarea>

            <label for="price">Price ($)</label>
            <input type="number" id="price" step="0.01" name="price" placeholder="0.00" value="{{ old('price') }}">

            <label for="image">Product Image</label>
            <input type="file" id="image" name="image" accept="image/*">

            <button type="submit" class="btn-save">Save Product</button>
        </form>

        <a href="{{ route('shop.dashboard') }}" class="btn-back">← Back to Dashboard</a>
    </div>
</body>
</html>