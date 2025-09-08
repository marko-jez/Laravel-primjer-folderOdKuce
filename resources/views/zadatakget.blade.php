<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h1>Forma za odlazak na POST</h1>
  <form action="{{route('admin.zadano')}}" method="POST">
    @csrf
    <input type="submit" value="Odi na POST">
  </form>
</body>
</html>