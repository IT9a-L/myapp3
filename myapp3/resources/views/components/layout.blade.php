@props([
    'title' => 'Hello World',
    'text' => 'Insert text here'
])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>{{ $title }}</title>
    <style>

        /* body  {
            background-color: antiquewhite;
        }
        .card{
            background-color: #e3e3e3;
            padding: 1rem;
            margin: auto;
        }
        .max-w-400{
        
       max-width: 400px;
        } */
    </style>
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}
</head>

<body class="bg-gray-800 m-7 p-5">
    {{-- <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
    </nav>
    <p>{{ $text }}</p> --}}
    <div>
        {{ $slot }}
    </div>
</body>

</html>