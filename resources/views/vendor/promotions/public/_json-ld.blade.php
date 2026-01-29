{{--
    <script type="application/ld+json">
    {
    "@context": "http://schema.org",
    "@type": "",
    "name": "{{ $promotion->title }}",
    "description": "{{ $promotion->summary !== '' ? $promotion->summary : strip_tags($promotion->body) }}",
    "image": [
    "{{ $promotion->present()->image() }}"
    ],
    "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ $promotion->uri() }}"
    }
    }
    </script>
--}}
