<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>{{ mb_strtoupper($title ?? 'Relatório de Atendimentos', 'UTF-8') }}</title>
    <style>
        /* Configuração exata da página A4 Paisagem (Landscape) para DomPDF */
        @page {
            size: A4 landscape;
            /* Altura total: 210mm | Margens sup/inf: 22mm + 17.5mm = 39.5mm -> Útil: ~170.5mm */
            margin: 2.2cm 1.0cm 1.75cm 1.0cm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 8.5pt;
            color: #1e293b;
            margin: 0;
            padding: 0;
            line-height: 1.15;
        }

        /* ================= CABEÇALHO FIXO COMPACTO ================= */
        header {
            position: fixed;
            top: -1.8cm;
            left: 0;
            right: 0;
            height: 1.55cm;
            border-bottom: 1px solid #334155;
            padding-bottom: 3px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
            padding: 0;
        }

        .header-logo {
            width: 24%;
            text-align: left;
        }

        .header-logo img {
            max-width: 135px;
            max-height: 44px;
            object-fit: contain;
        }

        .header-title {
            width: 52%;
            text-align: center;
            padding: 0 6px;
        }

        .header-title h1 {
            margin: 0;
            font-size: 11.5pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .header-meta {
            width: 24%;
            text-align: right;
        }

        .header-meta img {
            width: 34px;
            height: 34px;
            border: 1px solid #cbd5e1;
            padding: 1px;
            background: #ffffff;
            vertical-align: middle;
            margin-right: 4px;
        }

        .emitido-em {
            display: inline-block;
            vertical-align: middle;
            font-size: 7pt;
            color: #475569;
            text-align: left;
            line-height: 1.2;
        }

        /* ================= RODAPÉ FIXO COMPACTO ================= */
        footer {
            position: fixed;
            bottom: -1.45cm;
            left: 0;
            right: 0;
            height: 1.3cm;
        }

        .signature-box {
            text-align: center;
            margin-bottom: 3px;
        }

        .signature-line {
            width: 220px;
            margin: 0 auto 2px auto;
            border-top: 1px solid #334155;
        }

        .signature-label {
            font-size: 7.5pt;
            font-weight: bold;
            color: #334155;
        }

        .system-footer {
            border-top: 1px solid #cbd5e1;
            padding-top: 2px;
            font-size: 7pt;
            color: #64748b;
            text-align: left;
        }

        /* ================= CONTEÚDO PRINCIPAL ================= */
        .info-card {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
            border: 1px solid #94a3b8;
        }

        .info-card td {
            padding: 3px 8px;
            font-size: 8.5pt;
        }

        .info-label {
            width: 11%;
            background-color: #f1f5f9;
            font-weight: bold;
            color: #334155;
            text-transform: uppercase;
            font-size: 7.5pt;
            letter-spacing: 0.2px;
            border-right: 1px solid #94a3b8;
        }

        .info-value {
            width: 89%;
            background-color: #ffffff;
            font-weight: bold;
            color: #0f172a;
        }

        /* Tabela de Atendimentos */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .data-table th.section-title {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 3px 6px;
            text-align: center;
            border: 1px solid #1e293b;
        }

        .data-table th.col-header {
            background-color: #f1f5f9;
            color: #1e293b;
            font-size: 7.5pt;
            font-weight: bold;
            text-align: left;
            padding: 2.5px 5px;
            border: 1px solid #94a3b8;
        }

        .data-table th.col-center,
        .data-table td.col-center {
            text-align: center;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Altura compactada para caber exatamente 30 linhas em paisagem (A4 landscape) */
        .data-table tbody td {
            border: 1px solid #94a3b8;
            padding: 1.5px 5px;
            font-size: 7.5pt;
            height: 13.5px;
            color: #334155;
        }
    </style>
</head>

<body>

    <!-- CABEÇALHO -->
    <header>
        <table class="header-table">
            <tr>
                <td class="header-logo">
                    <img src="{{ public_path('img/logo.png') }}" alt="Logo">
                </td>
                <td class="header-title">
                    <h1>{{ mb_strtoupper($title ?? 'Relatório de Atendimentos', 'UTF-8') }}</h1>
                </td>
                <td class="header-meta">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(url()->current()) }}"
                        alt="QR Code">
                    <span class="emitido-em">
                        <strong>Emitido em:</strong><br>
                        {{ date('d/m/Y \à\s H:i:s') }}
                    </span>
                </td>
            </tr>
        </table>
    </header>

    <!-- RODAPÉ -->
    <footer>
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-label">Ass. do Responsável</div>
        </div>
        <div class="system-footer">
            <strong>SISPREM</strong> - Santana do Livramento/RS - HardSoft Sistemas ©
        </div>
    </footer>

    <!-- CONTEÚDO -->
    <main>
        <!-- Bloco do Conveniado -->
        <table class="info-card">
            <tr>
                <td class="info-label">Conveniado</td>
                <td class="info-value">{{ $person->name }}</td>
            </tr>
        </table>

        <!-- Grade de Atendimentos (30 linhas) -->
        <table class="data-table">
            <thead>
                <tr>
                    <th colspan="5" class="section-title">Atendimentos Realizados</th>
                </tr>
                <tr>
                    <th class="col-header col-center" style="width: 4%;">N°</th>
                    <th class="col-header col-center" style="width: 10%;">Data do Atendimento</th>
                    <th class="col-header col-center" style="width: 12%;">CPF</th>
                    <th class="col-header" style="width: 42%;">Paciente</th>
                    <th class="col-header" style="width: 26%;">Assinatura</th>
                </tr>
            </thead>
            <tbody>
                @for ($i = 0; $i < 30; $i++)
                    <tr>
                        <td class="col-center"><strong>{{ $i + 1 }}</strong></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </main>

</body>

</html>
