@php echo '<?xml version="1.0" encoding="UTF-8"?>'; @endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach($urls as $u)
        <url>
            <loc>{{ $u }}</loc>
        </url>
    @endforeach

    @foreach($portafolios as $p)
        <url>
            <loc>{{ route('portafolio.show', $p->slug) }}</loc>
            <lastmod>{{ optional($p->updated_at)->toAtomString() }}</lastmod>
        </url>
    @endforeach

    @foreach($servicios as $s)
        <url>
            <loc>{{ route('servicios.show', $s->slug) }}</loc>
            <lastmod>{{ optional($s->updated_at)->toAtomString() }}</lastmod>
        </url>
    @endforeach

    @foreach($clientes as $c)
        <url>
            <loc>{{ route('clientes.show', $c->slug) }}</loc>
            <lastmod>{{ optional($c->updated_at)->toAtomString() }}</lastmod>
        </url>
    @endforeach
</urlset>
