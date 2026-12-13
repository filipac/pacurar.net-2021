@php($ro = ICL_LANGUAGE_CODE === 'ro')
<div class="journal-audio">
    <h3>{{ $ro ? 'Un mesaj de la Iosua' : 'A message from Joshua' }}</h3>
    <audio controls preload="none" src="{{ get_stylesheet_directory_uri() }}/resources/{{ $ro ? 'v2' : 'v2_en' }}.mp3"></audio>
    <details>
        <summary>{{ $ro ? 'Nu înțeleg ce spune' : 'I can’t make that out' }}</summary>
        @if($ro)
            <p>Salutare, bine ați venit pe blogul lui Tata! Să știți că aici nu o să găsiți desene, v-am avertizat!</p>
        @else
            <p>Hello, welcome to daddy's blog! You should know that you won't find any cartoons around. You've been warned!</p>
        @endif
        <strong>{{ $ro ? 'Iosua' : 'Joshua' }} Pacurar</strong>
    </details>
</div>
