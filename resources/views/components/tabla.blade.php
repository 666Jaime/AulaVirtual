@props(['encabezados' => [], 'titulo' => null])

<div class="table-wrapper">
    @if($titulo)
        <div style="margin-bottom: 12px;">
            <h4 style="margin: 0; font-size: 1.1rem; color: #fff;">{{ $titulo }}</h4>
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
