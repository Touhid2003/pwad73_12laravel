<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
</head>
<body style="font-family: sans-serif; max-width: 700px; margin: 80px auto; padding: 0 20px;">
    <h1>Welcome</h1>
    <p>Log in to access the dashboard.</p>
    <a href="{{ route('login') }}">Log in</a>
</body>
</html><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | Dashboard</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f4f6f8;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }
        main {
            width: min(420px, calc(100% - 40px));
            padding: 40px 30px;
            box-sizing: border-box;
            text-align: center;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }
        h1 { margin: 0 0 12px; font-size: 28px; }
        p { margin: 0 0 26px; color: #6b7280; line-height: 1.6; }
        a {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 7px;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <main>
        <h1>Welcome</h1>
        <p>Sign in to access your dashboard.</p>
        <a href="{{ route('login') }}">Log in to Dashboard</a>
    </main>
</body>
</html>