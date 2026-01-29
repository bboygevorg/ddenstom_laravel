{{--
    <script type="application/ld+json">
    {
    "@context": "http://schema.org",
    "@type": "",
    "name": "{{ $certificate->title }}",
    "description": "{{ $certificate->summary !== '' ? $certificate->summary : strip_tags($certificate->body) }}",
    "image": [
    "{{ $certificate->present()->image() }}"
    ],
    "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ $certificate->uri() }}"
    }
    }
    </script>
--}}
