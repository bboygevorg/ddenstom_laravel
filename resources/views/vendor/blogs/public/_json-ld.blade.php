{{--
    <script type="application/ld+json">
    {
    "@context": "http://schema.org",
    "@type": "",
    "name": "{{ $blog->title }}",
    "description": "{{ $blog->summary !== '' ? $blog->summary : strip_tags($blog->body) }}",
    "image": [
    "{{ $blog->present()->image() }}"
    ],
    "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ $blog->uri() }}"
    }
    }
    </script>
--}}
