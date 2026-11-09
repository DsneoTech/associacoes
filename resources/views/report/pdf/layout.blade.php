{{-- Layout base dos PDFs de relatório. Seções: title, header, content --}}
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <style>
        @page { margin: 25px 30px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; }
        h1 { font-size: 15px; margin: 0 0 4px 0; }
        .header { margin-bottom: 12px; border-bottom: 2px solid #444; padding-bottom: 6px; }
        .header p { margin: 1px 0; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #eeeeee; text-align: left; }
        th, td { border-bottom: 1px solid #ddd; padding: 3px 4px; vertical-align: top; }
        .right-align { text-align: right; }
        .center { text-align: center; }
        .muted { color: #666; }
        .sub td { background: #f3f3f3; font-size: 8px; }
        .total td { border-top: 1px solid #888; font-weight: bold; }
        @yield('styles')
    </style>
</head>
<body>

    <div class="header">
        <h1>@yield('title')</h1>
        <p>{{ config('app.name') }} — gerado em {{ now()->format('d/m/Y H:i') }}</p>
        @yield('header')
    </div>

    @yield('content')

</body>
</html>
