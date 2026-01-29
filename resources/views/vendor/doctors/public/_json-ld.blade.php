{{--
    <script type="application/ld+json">
    {
    "@context": "http://schema.org",
    "@type": "",
    "name": "{{ $doctor->title }}",
    "description": "{{ $doctor->summary !== '' ? $doctor->summary : strip_tags($doctor->body) }}",
    "image": [
    "{{ $doctor->present()->image() }}"
    ],
    "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ $doctor->uri() }}"
    }
    }
    </script>
--}}
