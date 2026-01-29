{{--
    <script type="application/ld+json">
    {
    "@context": "http://schema.org",
    "@type": "",
    "name": "{{ $work->title }}",
    "description": "{{ $work->summary !== '' ? $work->summary : strip_tags($work->body) }}",
    "image": [
    "{{ $work->present()->image() }}"
    ],
    "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ $work->uri() }}"
    }
    }
    </script>
--}}
