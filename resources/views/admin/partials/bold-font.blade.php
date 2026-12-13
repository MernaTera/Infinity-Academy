@php
    $boldWeights = [300 => 500, 400 => 600, 500 => 600, 600 => 700, 700 => 800];
    $keepOriginal = $keepOriginal ?? '#adminSidebar';
    $latinRange = 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD';
@endphp
<style>
@foreach($boldWeights as $requested => $shown)
@font-face{font-family:'DM Sans';font-style:normal;font-weight:{{ $requested }};font-display:swap;src:url('{{ asset('fonts/dm-sans/dm-sans-latin-' . $shown . '-normal.woff2') }}') format('woff2');unicode-range:{{ $latinRange }}}
@font-face{font-family:'DM Sans Original';font-style:normal;font-weight:{{ $requested }};font-display:swap;src:url('{{ asset('fonts/dm-sans/dm-sans-latin-' . $requested . '-normal.woff2') }}') format('woff2')}
@endforeach
{{ $keepOriginal }}, {{ $keepOriginal }} *{font-family:'DM Sans Original','DM Sans',sans-serif}
</style>
