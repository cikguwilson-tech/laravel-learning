<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Dependency Injection</h1>   
    <ul>
        <li><strong>Interface Binding:</strong>{{ $interfaceMsg  }}</li>
        <li><strong>Standard Binding (Transient):</strong>{{ $standardMsg  }}</li>
        <li><strong>Singleton Binding:</strong>{{ $singletonMsg  }}</li>
    </ul>

    <h2>Singleton Test</h2>
    <ul>
        <li>First: {{ $first  }}</li>
        <li>Second: {{ $second  }}</li>
    </ul>
</body>
</html>