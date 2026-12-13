<div {{ $attributes->class('nativity') }}>
    <img class="nativity-scene" src="{{ get_stylesheet_directory_uri() }}/resources/nativity-cartoon.webp"
         alt="{{ ICL_LANGUAGE_CODE == 'ro' ? 'Maria și Iosif lângă Pruncul Isus culcat în iesle, sub steaua Betleemului.' : 'Mary and Joseph beside baby Jesus in the manger under the Star of Bethlehem.' }}"
         width="2061" height="763" fetchpriority="high" decoding="async">
    <div class="nativity-copy">
        {{ $slot }}
    </div>
</div>
