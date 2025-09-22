<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Print</title>
    <style>
        @media print {
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                color: #333;
            }
            .print-container {
                width: 100%;
                max-width: 800px;
                margin: 20px auto;
                padding: 20px;
                border: 1px solid #ddd;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }
            .header, .details, .barcode, .footer {
                margin-bottom: 20px;
            }
            .header {
                text-align: center;
                border-bottom: 1px solid #ddd;
                padding-bottom: 10px;
            }
            .header h1 {
                margin: 0;
                font-size: 24px;
                color: #000;
            }
            .details p {
                margin: 8px 0;
                font-size: 16px;
                line-height: 1.5;
            }
            .details p strong {
                color: #000;
            }
            .barcode {
                text-align: center;
            }
            .barcode img {
                width: 100%;
                max-width: 300px;
            }
            .footer {
                text-align: center;
                font-size: 14px;
                color: #666;
                border-top: 1px solid #ddd;
                padding-top: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="print-container">
        <div class="header">
            <h1>Document Details</h1>
        </div>
        <div class="details">
            <p><strong>Requisitioner:</strong> {{ $documents->requisitioner }}</p>
            <p><strong>Title:</strong> {{ $documents->title }}</p>
            <p><strong>Content:</strong> {{ $documents->content }}</p>
            <p><strong>Type:</strong> {{ $documents->type }}</p>
            <p><strong>Remarks:</strong> {{ $documents->remarks ?? 'N/A' }}</p>
            <p><strong>Forwarded By:</strong> {{ $documents->forwarded_by ?? 'N/A' }}</p>
            <p><strong>Forwarded Date:</strong> {{ $documents->forwarded_date ? $documents->forwarded_date->format('Y-m-d H:i:s') : 'N/A' }}</p>
        </div>
        <div class="barcode">
            <p><strong>Barcode:</strong></p>
            <img src="data:image/png;base64,{{ base64_encode($barcodeImage) }}" alt="Barcode">
        </div>
        <div class="footer">
            <p>Printed on {{ now()->format('Y-m-d H:i:s') }}</p>
        </div>
    </div>
</body>
</html>