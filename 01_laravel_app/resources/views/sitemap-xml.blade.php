{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($routes as $url)
  <url>
    <loc>{{ $url }}</loc>
    <lastmod>{{ date('Y-m-d') }}</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.8</priority>
  </url>
@endforeach
@foreach ($varieties as $variety)
  <url>
    <loc>{{ route('varieties.show', $variety->id) }}</loc>
    <lastmod>{{ $variety->updated_at ? $variety->updated_at->format('Y-m-d') : date('Y-m-d') }}</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.7</priority>
  </url>
@endforeach
</urlset>

