<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<bodys class="container mt-5">
    <h2>Form Submitted Data</h2>
    @if ($data)
       <ul class="list-group">
            @foreach ($data as $key => $value)
               <li class="list-group-item">{{ ucfirst($key)  }}: {{ $value  }}</li> 
            @endforeach
        </ul> 
    @else
        <p>No data available</p>
    @endif 
</body>
</html>