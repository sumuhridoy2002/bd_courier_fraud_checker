<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="data:image/svg+xml,
        <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'>
        <text y='.9em' font-size='90'>📦</text>
        </svg>">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 2rem;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }
        form {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }
        input[type="text"] {
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            width: 250px;
            outline: none;
            transition: all 0.2s;
        }
        input[type="text"]:focus {
            border-color: #007BFF;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }
        button {
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.2s;
        }
        button:hover {
            background-color: #0056b3;
        }
        
        .red-button {
            background-color: #cd2a2a;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.2s;
        }
        
        .red-button:hover {
            background-color: #8d1919;
        }
        
        .error {
            text-align: center;
            color: #dc3545;
            margin-bottom: 1rem;
        }
        .courier-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
        }
        .courier-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 300px;
            padding: 1.5rem;
            transition: transform 0.2s ease-in-out;
        }
        .courier-card:hover {
            transform: translateY(-5px);
        }
        .courier-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #007BFF;
        }
        .status {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .status.success { color: #28a745; }
        .status.fail { color: #dc3545; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 6px 4px;
            border-bottom: 1px solid #eee;
            color: #555;
        }
        td:first-child {
            font-weight: 600;
            color: #333;
        }
        .footer {
            text-align: center;
            margin-top: 2rem;
            color: #888;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    
    <h1>📦 {{ config('app.name', 'BD Courier Fraud Checker') }}</h1>

    {{-- Phone Number Input Form --}}
    <form method="GET" action="{{ url('/') }}">
        <input type="text" name="phone" value="{{ old('phone', request('phone') ?? '') }}" placeholder="018XXXXXXXX">
        <button type="submit">Check Now</button>
        <button type="button" class="red-button" onclick="window.location='{{ url('/') }}'">Reset</button>
    </form>

    @error('phone')
        <div class="error">{{ $message }}</div>
    @enderror

    {{-- Results --}}
    @if(!empty($results))
        <div class="courier-container">
            @foreach ($results as $name => $result)
                <div class="courier-card">
                    <div class="courier-title">{{ $name }}</div>
                    <div class="status {{ $result['status'] ? 'success' : 'fail' }}">
                        {{ $result['message'] }}
                    </div>

                    @if(isset($result['data']))
                        <table>
                            <tr><td>Delivered</td><td>{{ $result['data']['success'] }}</td></tr>
                            <tr><td>Cancelled</td><td>{{ $result['data']['cancel'] }}</td></tr>
                            <tr><td>Total</td><td>{{ $result['data']['total'] }}</td></tr>
                            <tr><td>Delivered %</td><td>{{ $result['data']['deliveredPercentage'] }}%</td></tr>
                            <tr><td>Return %</td><td>{{ $result['data']['returnPercentage'] }}%</td></tr>
                        </table>
                    @else
                        <p style="color:#999;">No data available.</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <div class="footer">
        &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }} by 
        <a href="http://github.com/sumuhridoy2002" target="_blank">Md. Hridoy</a>
    </div>
</body>
</html>