@php
    $logoPath = public_path('img/Logo_Padang.png');
@endphp

<table style="width: 100%; border-collapse: collapse; margin-bottom: 8px;">
    <tr>
        <td style="width: 76px; border: none; vertical-align: middle; text-align: left;">
            @if(file_exists($logoPath))
                <img src="{{ $logoPath }}" alt="Logo Kota Padang" style="width: 62px; height: auto;">
            @endif
        </td>
        <td style="border: none; vertical-align: middle; text-align: center;">
            <h2>PEMERINTAH KOTA PADANG</h2>
            <h2>BADAN KEPEGAWAIAN DAERAH</h2>
            <p>Jl. Bagindo Azis Chan No. 4 Padang</p>
            <p>Telepon: (0751) 123456 | Email: bkd@padang.go.id</p>
        </td>
        <td style="width: 76px; border: none;"></td>
    </tr>
</table>