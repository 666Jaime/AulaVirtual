@props(['titulo' => null, 'encabezados' => []])

<div class="table-wrapper">
    @if($titulo)
        <div style="padding: 12px 14px 0;">
            <h4 style="margin: 0; font-size: 1rem; font-weight: 800; color: var(--text);">{{ $titulo }}</h4>
        </div>
    @endif
    <table {{ $attributes->merge(['class' => 'data-table']) }}>
        @if(!empty($encabezados))
            <thead>
                <tr>
                    @foreach($encabezados as $encabezado)
                        <th>{{ $encabezado }}</th>
                    @endforeach
                </tr>
            </thead>
        @endif
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
