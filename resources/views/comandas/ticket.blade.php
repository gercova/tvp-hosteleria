<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ticket {{ $comanda->numero }}</title>
    <style>
        @media print { @page { size: 80mm auto; margin: 0; } body { margin: 0; } .no-print { display: none; } }
        body { font-family: 'Courier New', monospace; font-size: 12px; max-width: 80mm; margin: 0 auto; padding: 8mm; color: #000; }
        h1 { font-size: 14px; text-align: center; margin: 0 0 4px; }
        .center { text-align: center; }
        .sep { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        td { padding: 2px 0; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .total { font-size: 14px; }
    </style>
</head>
<body>
    <div class="center">
        @if($empresa->logo)<img src="{{ public_path('storage/'.$empresa->logo) }}" style="max-height:50px;"><br>@endif
        <h1>{{ $empresa->nombre }}</h1>
        @if($empresa->direccion)<div>{{ $empresa->direccion }}, {{ $empresa->localidad }}</div>@endif
        @if($empresa->nif_cif)<div>NIF: {{ $empresa->nif_cif }}</div>@endif
        @if($empresa->telefono)<div>{{ $empresa->telefono }}</div>@endif
        @if($empresa->cabecera_ticket)<div style="margin-top:4px">{{ $empresa->cabecera_ticket }}</div>@endif
    </div>

    <div class="sep"></div>
    <div><strong>Comanda:</strong> {{ $comanda->numero }}</div>
    <div><strong>Fecha:</strong> {{ ($comanda->cierre ?? $comanda->apertura)->format('d/m/Y H:i') }}</div>
    @if($comanda->mesa)<div><strong>Mesa:</strong> {{ $comanda->mesa->salon->nombre }} - {{ $comanda->mesa->numero }}</div>@endif
    <div><strong>Camarero:</strong> {{ $comanda->user->name }}</div>

    <div class="sep"></div>
    <table>
        <thead>
            <tr style="border-bottom:1px solid #000"><td>Producto</td><td class="right">Uds</td><td class="right">PVP</td><td class="right">Total</td></tr>
        </thead>
        <tbody>
            @foreach($comanda->items as $it)
                <tr>
                    <td>{{ $it->producto_nombre }}</td>
                    <td class="right">{{ rtrim(rtrim(number_format($it->cantidad,2,',',''),'0'),',') }}</td>
                    <td class="right">{{ $empresa->formatearImporte($it->precio_unitario) }}</td>
                    <td class="right">{{ $empresa->formatearImporte($it->total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="sep"></div>
    <table>
        <tr><td>Subtotal</td><td class="right">{{ $empresa->formatearImporte($comanda->subtotal) }}</td></tr>
        <tr><td>IVA</td><td class="right">{{ $empresa->formatearImporte($comanda->iva_total) }}</td></tr>
        @if($comanda->servicio>0)<tr><td>Servicio</td><td class="right">{{ $empresa->formatearImporte($comanda->servicio) }}</td></tr>@endif
        <tr class="bold total"><td>TOTAL</td><td class="right">{{ $empresa->formatearImporte($comanda->total) }}</td></tr>
    </table>

    @if($comanda->pago_efectivo>0 || $comanda->pago_tarjeta>0)
        <div class="sep"></div>
        @if($comanda->pago_efectivo>0)<div>Pago efectivo: {{ $empresa->formatearImporte($comanda->pago_efectivo) }}</div>@endif
        @if($comanda->pago_tarjeta>0)<div>Pago tarjeta: {{ $empresa->formatearImporte($comanda->pago_tarjeta) }}</div>@endif
        @if($comanda->cambio>0)<div class="bold">Cambio: {{ $empresa->formatearImporte($comanda->cambio) }}</div>@endif
    @endif

    @if($empresa->pie_ticket)
        <div class="sep"></div>
        <div class="center">{{ $empresa->pie_ticket }}</div>
    @endif

    <div class="no-print" style="text-align:center;margin-top:20px;">
        <button onclick="window.print()" style="padding:8px 16px;font-size:14px">🖨️ Imprimir</button>
    </div>

    <script>window.onload = () => setTimeout(() => window.print(), 300);</script>
</body>
</html>
