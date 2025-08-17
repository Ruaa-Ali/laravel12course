<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form method="post" action="{{ route('save') }}">
        @csrf
        {{-- cross site request forgery --}}
        <label for="name">task name</label>
        <input type="text" name="name">
        @error('name')
        {{ $message }}
        @enderror

        <label for="phone">phone</label>
        <input type="text" name="phone">
        @error('phone')
        {{ $message }}
        @enderror

        <button type="submit">Save</button>
    </form>
</body>
</html>