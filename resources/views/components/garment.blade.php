@props(['category', 'view' => 'front'])
{{--
    Garment silhouette, viewBox 0 0 290 300. Colours come from CSS variables
    (--garment, --garment-seam, --garment-edge) set on a parent, so a colour
    change recolours the drawing without re-rendering it.
    Front view: buttons / pockets / collars. Back view: back neckline + centre seam.
--}}
@php
    $front = $view === 'front';
    $ribs = fn (float $x1, float $x2, float $y1, float $y2, float $step = 7) => collect(range($x1, $x2, $step))
        ->map(fn ($x) => "M{$x} {$y1} L{$x} {$y2}")->implode(' ');
@endphp
<svg {{ $attributes->merge(['class' => 'garment']) }} viewBox="0 0 290 300" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" preserveAspectRatio="xMidYMid meet">
    <g filter="url(#garment-shadow)">
    @switch($category)
        @case('jackets')
            <path class="garment-body" d="M118 40 L84 52 C70 57 62 68 58 86 L40 206 C39 212 42 216 48 217 L62 219 C67 220 70 217 71 212 L86 120 L88 258 C88 262 91 265 95 265 L195 265 C199 265 202 262 202 258 L204 120 L219 212 C220 217 223 220 228 219 L242 217 C248 216 251 212 250 206 L232 86 C228 68 220 57 206 52 L172 40 C163 47 127 47 118 40 Z" />
            </g>
            @if ($front)
                <path class="garment-shade" d="M118 40 L145 150 L172 40 C163 47 127 47 118 40 Z" />
                <path class="garment-seam" d="M118 40 L103 63 L121 71 L145 150 M172 40 L187 63 L169 71 L145 150 M145 150 L145 265" />
                <path class="garment-seam" d="M100 204 h30 v9 h-30 z M160 204 h30 v9 h-30 z" />
                <circle class="garment-dot" cx="145" cy="172" r="3.2" />
                <circle class="garment-dot" cx="145" cy="203" r="3.2" />
                <circle class="garment-dot" cx="145" cy="234" r="3.2" />
            @else
                <path class="garment-seam" d="M118 40 C128 51 162 51 172 40 M145 49 L145 265 M92 96 C118 104 172 104 198 96" />
            @endif
            <path class="garment-seam" d="M41 199 L73 203 M249 199 L217 203" />
            @break

        @case('cardigans')
            <path class="garment-body" d="M120 40 L88 50 C74 55 66 66 62 84 L46 214 C45 220 48 224 54 225 L66 227 C71 228 74 225 75 220 L90 124 L90 266 C90 270 93 272 97 272 L193 272 C197 272 200 270 200 266 L200 124 L215 220 C216 225 219 228 224 227 L236 225 C242 224 245 220 244 214 L228 84 C224 66 216 55 202 50 L170 40 C161 46 129 46 120 40 Z" />
            </g>
            @if ($front)
                <path class="garment-shade" d="M120 40 L145 166 L170 40 C161 46 129 46 120 40 Z" />
                <path class="garment-seam" d="M120 40 L145 166 L170 40 M127 41 L145 132 L163 41 M145 166 L145 272" />
                <path class="garment-seam" d="M101 212 h28 v30 h-28 z M161 212 h28 v30 h-28 z" />
                @foreach ([182, 204, 226, 248] as $y)
                    <circle class="garment-dot" cx="145" cy="{{ $y }}" r="2.6" />
                @endforeach
            @else
                <path class="garment-seam" d="M120 40 C129 50 161 50 170 40 M145 48 L145 258" />
            @endif
            <path class="garment-seam" d="M90 258 L200 258 M47 207 L77 211 M243 207 L213 211" />
            <path class="garment-seam" style="opacity:.55" d="{{ $ribs(96, 196, 260, 270, 6) }}" />
            @break

        @case('pullovers')
            <path class="garment-body" d="M120 42 L82 54 C68 59 60 70 56 88 L40 210 C39 216 42 220 48 221 L62 223 C67 224 70 221 71 216 L86 126 L86 250 C86 254 89 256 93 256 L197 256 C201 256 204 254 204 250 L204 126 L219 216 C220 221 223 224 228 223 L242 221 C248 220 251 216 250 210 L234 88 C230 70 222 59 208 54 L170 42 C162 52 128 52 120 42 Z" />
            </g>
            @if ($front)
                <path class="garment-seam" d="M115 45 C123 64 167 64 175 45" />
            @else
                <path class="garment-seam" d="M116 44 C126 54 164 54 174 44 M145 52 L145 236" />
            @endif
            <path class="garment-seam" d="M86 236 L204 236 M41 196 L72 200 M249 196 L218 200" />
            <path class="garment-seam" style="opacity:.6" d="{{ $ribs(92, 198, 238, 254, 6) }} {{ $ribs(45, 69, 201, 218, 6) }} {{ $ribs(221, 245, 201, 218, 6) }}" />
            @break

        @case('blouses')
            <path class="garment-body" d="M122 40 L90 50 C77 55 70 64 66 80 L50 208 C49 214 52 218 58 219 L70 221 C75 222 78 219 79 214 L94 118 C92 160 92 200 94 246 C112 257 178 257 196 246 C198 200 198 160 196 118 L211 214 C212 219 215 222 220 221 L232 219 C238 218 241 214 240 208 L224 80 C220 64 213 55 200 50 L168 40 C160 47 130 47 122 40 Z" />
            </g>
            @if ($front)
                <path class="garment-body" d="M122 40 C130 47 160 47 168 40 L160 66 L145 53 L130 66 Z" style="stroke: var(--garment-seam)" />
                <path class="garment-seam" d="M141 56 L141 250 M149 56 L149 250" style="opacity:.75" />
                @foreach ([82, 112, 142, 172, 202, 232] as $y)
                    <circle class="garment-dot" cx="145" cy="{{ $y }}" r="2.3" />
                @endforeach
            @else
                <path class="garment-seam" d="M122 40 C131 50 159 50 168 40 M98 74 C122 84 168 84 192 74 M145 50 L145 252" />
            @endif
            <path class="garment-seam" d="M51 199 L80 203 M239 199 L210 203" />
            @break

        @case('tops')
            <path class="garment-body" d="M122 46 L92 56 C82 60 74 66 68 76 L46 112 L74 128 L94 104 L94 236 C94 240 97 242 101 242 L189 242 C193 242 196 240 196 236 L196 104 L216 128 L244 112 L222 76 C216 66 208 60 198 56 L168 46 C162 62 128 62 122 46 Z" />
            </g>
            @if ($front)
                <path class="garment-seam" d="M117 48 C125 70 165 70 173 48" />
            @else
                <path class="garment-seam" d="M119 47 C128 56 162 56 171 47 M145 54 L145 242" />
            @endif
            <path class="garment-seam" d="M94 230 L196 230 M51 104 L77 120 M239 104 L213 120" />
            @break

        @case('dresses')
            <path class="garment-body" d="M124 36 L102 44 C94 47 88 52 84 60 L70 90 L92 102 L102 88 C104 106 106 118 108 128 C100 170 80 230 66 276 C100 286 190 286 224 276 C210 230 190 170 182 128 C184 118 186 106 188 88 L198 102 L220 90 L206 60 C202 52 196 47 188 44 L166 36 C160 52 130 52 124 36 Z" />
            </g>
            @if ($front)
                <path class="garment-seam" d="M119 38 C127 60 163 60 171 38 M120 128 L118 102 M170 128 L172 102" />
            @else
                <path class="garment-seam" d="M122 37 C131 46 159 46 168 37 M145 44 L145 278" />
                <path class="garment-seam garment-dash" d="M141 46 L141 120 M149 46 L149 120" />
            @endif
            <path class="garment-seam" d="M108 128 C126 134 164 134 182 128 M70 266 C104 276 186 276 220 266 M73 84 L94 96 M217 84 L196 96" />
            @break

        @case('pants')
            <path class="garment-body" d="M96 28 L194 28 L197 46 L224 280 C224 284 221 286 217 286 L160 286 C156 286 153 284 153 280 L145 126 L137 280 C137 284 134 286 130 286 L73 286 C69 286 66 284 66 280 L93 46 Z" />
            </g>
            <path class="garment-seam" d="M93 46 L197 46 M112 28 L112 46 M178 28 L178 46" />
            @if ($front)
                <path class="garment-seam" d="M152 46 L152 106 C152 114 149 118 145 121 M145 46 L145 121 M99 50 C107 70 116 79 125 81 M191 50 C183 70 174 79 165 81" />
                <circle class="garment-dot" cx="148" cy="37" r="2.6" />
                <path class="garment-seam" style="opacity:.45" d="M110 90 L100 282 M180 90 L190 282" />
            @else
                <path class="garment-seam" d="M145 28 L145 126 M106 62 h28 v24 h-28 z M156 62 h28 v24 h-28 z" />
                <path class="garment-seam" style="opacity:.45" d="M110 100 L100 282 M180 100 L190 282" />
            @endif
            @break

        @case('skirts')
        @default
            <path class="garment-body" d="M100 38 L190 38 L192 54 C206 110 222 180 236 250 C238 258 234 262 226 263 C190 270 100 270 64 263 C56 262 52 258 54 250 C68 180 84 110 98 54 Z" />
            </g>
            <path class="garment-seam" d="M98 54 L192 54" />
            @php
                $pleats = collect([-3, -2, -1, 0, 1, 2, 3])->reject(fn ($i) => ! $front && $i === 0)
                    ->map(fn ($i) => 'M'.(145 + $i * 13).' 56 L'.(145 + $i * 25).' 264')->implode(' ');
            @endphp
            <path class="garment-seam" style="opacity:.7" d="{{ $pleats }}" />
            @if ($front)
                <circle class="garment-dot" cx="182" cy="46" r="2.6" />
            @else
                <path class="garment-seam" d="M145 38 L145 54 M145 56 L145 264" />
                <path class="garment-seam garment-dash" d="M141 56 L141 118" />
            @endif
    @endswitch
</svg>
