<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search – {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            *{box-sizing:border-box;margin:0;padding:0}
            body{font-family:'Instrument Sans',system-ui,sans-serif;background:#fdfdfc;color:#1b1b18;min-height:100vh;padding:2rem;line-height:1.5}
            .container{max-width:42rem;margin:0 auto}
            h1{font-size:1.5rem;margin-bottom:1.5rem;font-weight:600}
            form{display:flex;gap:0.5rem;margin-bottom:2rem}
            input[type="text"]{flex:1;padding:0.5rem 0.75rem;border:1px solid #e3e3e0;border-radius:0.25rem;font-size:1rem}
            input[type="text"]:focus{outline:none;border-color:#1b1b18}
            button{padding:0.5rem 1rem;background:#1b1b18;color:#fff;border:none;border-radius:0.25rem;font-size:1rem;cursor:pointer;font-weight:500}
            button:hover{opacity:0.9}
            .results h2{font-size:1.125rem;margin-bottom:1rem;font-weight:600}
            .result-item{padding:1rem;border:1px solid #e3e3e0;border-radius:0.25rem;margin-bottom:0.75rem;background:#fff}
            .result-item strong{display:block;margin-bottom:0.25rem}
            .result-item .meta{font-size:0.875rem;color:#706f6c;margin-top:0.5rem}
            .result-item .score{font-size:0.875rem;font-weight:500;margin-top:0.25rem}
            .empty{color:#706f6c;font-style:italic}
        </style>
    @endif
</head>
<body>
    <div class="container">
        <h1>Search</h1>
        <form action="{{ url('/search') }}" method="get" role="search">
            <input type="text" name="q" value="{{ old('q', $q) }}" placeholder="Search categories, services, keywords..." autofocus>
            <button type="submit">Search</button>
        </form>

        <section class="results" aria-label="Search results">
            @if ($q !== '')
                <h2>Results {{ $results->isEmpty() ? '' : '(' . $results->count() . ')' }}</h2>
                @if ($results->isEmpty())
                    <p class="empty">No results found.</p>
                @else
                    @foreach ($results as $row)
                        <article class="result-item">
                            <strong>{{ $row->service }}</strong>
                            <div>{{ $row->main_category }} › {{ $row->sub_category }}</div>
                            @if (!empty($scores[$row->id]))
                                <div class="score">Similarity: {{ number_format($scores[$row->id] * 100, 1) }}%</div>
                            @endif
                            @if ($row->keywords)
                                <div class="meta">Keywords: {{ Str::limit($row->keywords, 120) }}</div>
                            @endif
                        </article>
                    @endforeach
                @endif
            @endif
        </section>
    </div>
</body>
</html>
