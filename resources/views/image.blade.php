
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض صورة</title>
    <style>
        body {
            font-family: Tahoma, sans-serif;
            text-align: center;
            background: #f4f4f4;
            margin: 0;
            padding: 40px;
        }
        img {
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
            height: auto;
        }
    </style>
</head>
<body>

    <h2>عرض الصورة</h2>

    {{-- استخدم دالة asset للوصول إلى الصورة داخل public/posts --}}
    <img src="{{ asset('storage/posts/a3dd7bb8-4e36-4d34-8b29-9a4a971b4a7c.jpg') }}" alt="صورة منشور">

</body>
</html>
