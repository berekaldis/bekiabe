<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — {{ $company->name ?? 'Bekiabe Trading PLC' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/bekiabe-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ict-admin min-h-screen bg-[#fcfaf7] flex flex-col justify-center items-center p-4 text-[#2c2017] antialiased">
    <div class="w-full max-w-sm space-y-6">
        <div class="text-center space-y-2.5">
            <div class="mx-auto h-14 w-14 rounded-full bg-[#10241D] ring-2 ring-amber-500/40 p-1.5 flex items-center justify-center overflow-hidden shadow-sm">
                <img src="{{ asset($company->logo ?? 'images/brand/bekiabe-logo.png') }}" alt="Bekiabe Logo" class="h-full w-full object-contain rounded-full">
            </div>
            <h1 class="text-xl font-bold tracking-tight text-amber-950">{{ $company->name ?? 'Bekiabe Trading PLC' }}</h1>
            <p class="text-xs font-medium text-[#786a5e]">Sign in to the Admin Portal</p>
        </div>

        <div class="cs-card p-6 shadow-xs space-y-4">
            @if(session('success'))
                <div class="rounded-md border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-medium text-emerald-900">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-900">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="rounded-md border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-900">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="username" class="block text-xs font-medium text-[#2c2017] mb-1.5">Username or Email</label>
                    <input id="username" name="username" type="text" required autofocus value="{{ old('username') }}" placeholder="Admin" class="cs-input">
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-[#2c2017] mb-1.5">Password</label>
                    <input id="password" name="password" type="password" required placeholder="••••••••" class="cs-input">
                </div>

                <label class="flex items-center gap-2 text-xs text-[#786a5e]">
                    <input type="checkbox" name="remember" class="rounded border-[#e6dfd3] text-amber-700 focus:ring-amber-700">
                    <span>Keep me signed in on this workstation</span>
                </label>

                <button type="submit" class="cs-btn-primary w-full py-2.5">Sign in</button>
            </form>
        </div>

        <p class="text-center text-[11px] text-[#786a5e]">
            Developed By F12 ICT Solution
        </p>
    </div>
</body>
</html>
