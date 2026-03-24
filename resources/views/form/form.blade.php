<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submission</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Registration Form</h2>
    <form action="{{ route('form.handle')  }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Name</label> 
            <input type="text", name="name", class="form-control", value="{{ old('name')  }}">
            @error('name') <div class="text-danger">{{ $message  }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email", name="email", class="form-control", value="{{ old('email')  }}"> 
            @error('email') <div class="text-danger">{{ $message  }}</div> @enderror
        </div>
        
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</body>
</html>