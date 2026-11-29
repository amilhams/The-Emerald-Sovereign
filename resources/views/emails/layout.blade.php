<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'The Emerald Sovereign Hotel' }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f6f8;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #334155;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        table {
            border-spacing: 0;
            border-collapse: collapse;
        }
        td {
            padding: 0;
        }
        img {
            border: 0;
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #f4f6f8;
            padding-bottom: 40px;
        }
        .main-container {
            background-color: #ffffff;
            margin: 0 auto;
            width: 100%;
            max-width: 600px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        .header {
            background-color: #082717;
            padding: 32px 24px;
            text-align: center;
            border-bottom: 3px solid #e3c281;
        }
        .header-title {
            color: #e3c281;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin: 8px 0 0 0;
        }
        .header-subtitle {
            color: #accfb6;
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin: 4px 0 0 0;
        }
        .content {
            padding: 36px 32px;
        }
        .greeting {
            font-size: 18px;
            font-weight: 700;
            color: #082717;
            margin-bottom: 16px;
        }
        .intro-text {
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
            margin-bottom: 24px;
        }
        .card-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 24px;
        }
        .card-box-title {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #082717;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 13px;
        }
        .info-label {
            color: #64748b;
        }
        .info-value {
            font-weight: 600;
            color: #0f172a;
            text-align: right;
        }
        .total-row {
            border-top: 2px dashed #cbd5e1;
            margin-top: 10px;
            padding-top: 10px;
        }
        .total-amount {
            color: #082717;
            font-size: 16px;
            font-weight: 800;
        }
        .btn-primary {
            display: inline-block;
            background-color: #082717;
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            border: 1px solid #e3c281;
        }
        .btn-container {
            text-align: center;
            margin: 32px 0 20px 0;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .badge-info {
            background-color: #e0f2fe;
            color: #075985;
        }
        .footer {
            background-color: #082717;
            color: #94a3b8;
            padding: 24px;
            text-align: center;
            font-size: 12px;
            line-height: 1.5;
        }
        .footer a {
            color: #e3c281;
            text-decoration: none;
        }
        .divider {
            height: 1px;
            background-color: #1f3d2b;
            margin: 16px 0;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <center>
            <table class="main-container" width="100%" cellpadding="0" cellspacing="0">
                <!-- Header -->
                <tr>
                    <td class="header">
                        <div class="header-title">THE EMERALD SOVEREIGN</div>
                        <div class="header-subtitle">Luxury Hotel &amp; Sanctuary</div>
                    </td>
                </tr>

                <!-- Content Body -->
                <tr>
                    <td class="content">
                        @yield('content')
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td class="footer">
                        <p style="margin: 0 0 8px 0; font-weight: 600; color: #ffffff;">The Emerald Sovereign Hotel</p>
                        <p style="margin: 0 0 12px 0;">Jl. Sovereign Boulevard No. 1, Jakarta, Indonesia</p>
                        <p style="margin: 0 0 12px 0;">
                            Telepon: +62 21 555 8899 | Email: <a href="mailto:reservations@theemeraldsovereign.com">reservations@theemeraldsovereign.com</a>
                        </p>
                        <div class="divider"></div>
                        <p style="margin: 0; font-size: 11px; color: #64748b;">
                            &copy; {{ date('Y') }} The Emerald Sovereign Hotel. Seluruh hak cipta dilindungi undang-undang.
                            <br>Email ini dikirim secara otomatis oleh sistem reservasi hotel.
                        </p>
                    </td>
                </tr>
            </table>
        </center>
    </div>
</body>
</html>
