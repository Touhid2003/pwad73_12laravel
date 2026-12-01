<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Student</title>
    <style>
        body {
            margin: 0;
            padding: 40px 16px;
            background: #f4f6f8;
            color: #263238;
            font-family: Arial, sans-serif;
        }

        .form-card {
            max-width: 560px;
            margin: 0 auto;
            padding: 24px;
            background: #fff;
            border: 1px solid #e1e5e9;
            border-radius: 8px;
        }

        h1 {
            margin: 0 0 20px;
            font-size: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px 6px;
        }

        td:first-child {
            width: 110px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 9px;
            border: 1px solid #ccd2d8;
            border-radius: 4px;
        }

        .submit-button {
            padding: 9px 16px;
            border: 0;
            border-radius: 4px;
            background: #2563eb;
            color: #fff;
            cursor: pointer;
        }

        @media (max-width: 480px) {
            .form-card {
                padding: 16px;
            }

            td {
                display: block;
                width: 100%;
            }

            td:first-child {
                padding-bottom: 2px;
            }
        }
    </style>
</head>
<body>
    <main class="form-card">
        <h1>Edit Student</h1>

         <form action="{{ url('/students/update/'.$student->id) }}" method="POST">
            @csrf
            <table>
                <tr>
                    <td><label for="name">Name</label></td>
                    <td><input id="name" type="text" name="name"  value="{{ $student->name }}" placeholder="Enter your name" required></td>
                </tr>
                <tr>
                    <td><label for="email">Email</label></td>
                    <td><input id="email" type="email" name="email"  value="{{ $student->email }}" placeholder="Enter your email" required></td>
                </tr>
                <tr>
                    <td><label for="phone">Phone</label></td>
                    <td><input id="phone" type="tel" name="phone"  value="{{ $student->phone }}" placeholder="Enter your phone" required></td>
                </tr>
                <tr>
                    <td>Gender</td>
                    <td>
                        <label><input type="radio" name="gender"  value="male"
                            {{ $student->gender == 'male' ? 'checked' : '' }} required> Male</label>
                        <label><input type="radio" name="gender"  value="female"
                            {{ $student->gender == 'female' ? 'checked' : '' }} required> Female</label>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td><button class="submit-button" type="submit">Update Student</button></td>
                </tr>
            </table>
        </form>
    </main>
</body>
</html>