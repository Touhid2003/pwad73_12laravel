<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <title>Document</title>
</head>
<body>
    <form action="{{url('/students/create')}}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Student Name">

    <input type="email" name="email" placeholder="Student Email">

    <input type="text" name="phone" placeholder="Student Phone">

    <button type="submit">Submit</button>
    @if(session('success'))
<script>
    toastr.success("{{ session('success') }}");
</script>
@endif
</form>
</body>
</html>