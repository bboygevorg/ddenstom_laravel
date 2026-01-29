{{--
    <script type="application/ld+json">
    {
    "@context": "http://schema.org",
    "@type": "",
    "name": "{{ $equipment->title }}",
    "description": "{{ $equipment->summary !== '' ? $equipment->summary : strip_tags($equipment->body) }}",
    "image": [
    "{{ $equipment->present()->image() }}"
    ],
    "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ $equipment->uri() }}"
    }
    }
    </script>
--}}
