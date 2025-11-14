<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Certificate of Destruction</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .center-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .certificate-container {
            position: relative;
            width: auto;
            display: inline-block;
            background: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .certificate-image {
            width: 100%;
            height: auto;
            display: block;
        }

        .content-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            padding: 40px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .certificate-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
        }

        .certificate-title {
            font-size: 28px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .certificate-description {
            font-size: 14px;
            line-height: 1.8;
            color: #334155;
            text-align: justify;
            max-width: 100%;
        }

        .waste-table-section {
            margin: 30px 0;
        }

        .waste-table-section h2 {
            color: #1e3a8a;
            font-size: 20px;
            margin-bottom: 15px;
            text-align: center;
        }

        .waste-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.95);
        }

        .waste-table thead {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
        }

        .waste-table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            border: 1px solid #cbd5e1;
        }

        .waste-table tbody tr {
            transition: background-color 0.2s;
        }

        .waste-table tbody tr:nth-child(even) {
            background-color: rgba(248, 250, 252, 0.95);
        }

        .waste-table tbody tr:hover {
            background-color: rgba(224, 242, 254, 0.95);
        }

        .waste-table td {
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            font-size: 13px;
            color: #334155;
        }

        .waste-table td:first-child {
            text-align: center;
            font-weight: 600;
            color: #1e3a8a;
        }

        .waste-table td:nth-child(3),
        .waste-table td:nth-child(4) {
            text-align: right;
            font-weight: 500;
        }

        .treatment-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .treatment-landfill {
            background-color: #fef3c7;
            color: #92400e;
        }

        .treatment-recycling {
            background-color: #d1fae5;
            color: #065f46;
        }

        .certificate-footer {
            margin-top: 40px;
            padding: 20px;
            background-color: rgba(241, 245, 249, 0.95);
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-item {
            text-align: center;
        }

        .footer-label {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .footer-value {
            font-size: 14px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .header1 {
            text-align: center;
            margin-bottom: -20px;
        }

        .header2 {
            text-align: center;
            font-size: 25px;
            margin-bottom: -10px;
        }

        .header3 {
            text-align: center;
            margin-bottom: -20px;
        }

        .header4 {
            text-align: center;
        }

        .header5 {
            text-align: center;
            margin-bottom: -70px;
        }

        .header6 {
            text-align: center;
            margin-bottom: -20px;
        }

        /* Print styles */
        @media print {
            body {
                padding: 0;
                background: white;
            }

            .certificate-container {
                box-shadow: none;
            }

            .center-wrapper {
                min-height: auto;
            }

            .waste-table tbody tr:hover {
                background-color: transparent;
            }
        }
    </style>
</head>

<body>
    @php
        $prefix = 'WSD';
        $year = date('y');
        $randomNumber = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);

        $certificateNumber = "$prefix/$year/$randomNumber";
    @endphp
    <div class="center-wrapper">
        <div class="certificate-container">
            <!-- Background Certificate Image -->
            <img src="{{ asset('assets/images/certificate/certificate.png') }}" alt="Certificate Template" id="certImage"
                style="width: 1400px; height: auto;" class="certificate-image">

            <div style="position:absolute;top:872px;right:68px;font-size:20px;font-weight:bold;color: #060606;">
                {{ date('jS F, Y') }}
            </div>

            <div style="position:absolute;top:913px;right:68px;font-size:20px;font-weight:bold;color: #060606;">
                {{ $certificateNumber }}
            </div>

            <div style="position:absolute;top:800px;right:550px;font-size:20px;font-weight:bold;color: #060606;">
                <img src="{{ asset('assets/images/certificate/signature.jpeg') }}" alt="Signature" id="certImage"
                    style="width: 150px; height: auto;" class="signature-image">
            </div>

            <!-- Overlayed Content -->
            <div class="content-overlay">
                <!-- Certificate Header -->
                <div class="certificate-header">
                    <div class="certificate-title">CERTIFICATE OF DESTRUCTION</div>
                    <div class="certificate-description">
                        <div class="header1">This Certificate of treatment is issued to:</div><br>
                        <div class="header2"><strong>{{ $companyName }}, GHANA</strong></div><br>
                        <div class="header3">For the treatment and disposal of waste in
                            <strong>{{ $monthName }}, {{ date('Y') }}</strong>.
                        </div><br>
                        <div class="header4">The waste was transferred from <strong>{{ $companyName }}'s</strong> in
                            <strong>{{ $site ?? 'Takoradi' }}</strong> to Zoil's site located at Nyankrom
                        </div>
                        <div class="header6">Shamma for treatment and disposal.</div><br>
                        <div class="header5">Below is the list of waste received and treatment given.</div>
                    </div>
                </div>

                <!-- Waste Data Table Section -->
                <div class="waste-table-section">
                    <table class="waste-table">
                        <thead>
                            <tr>
                                <th>S/N</th>
                                <th>Waste Description</th>
                                <th>Quantity Received (kg)</th>
                                <th>Quantity Received (m³)</th>
                                <th>Treatment Option</th>
                            </tr>
                        </thead>
                        <tbody id="wasteTableBody">
                            <!-- Data will be inserted here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const wasteCollection = @json($data);

        function populateWasteTable(data) {
            const tbody = document.getElementById('wasteTableBody');
            tbody.innerHTML = '';

            data.forEach((item, index) => {
                const row = document.createElement('tr');

                row.innerHTML = `
                <td>${index + 1}</td>
                <td>${item.waste_type}</td>
                <td>${item.total_kg.toFixed(2)}</td>
                <td>${item.total_m3.toFixed(2)}</td>
                <td>${item.treatment_option}</td>
            `;

                tbody.appendChild(row);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            populateWasteTable(wasteCollection);
        });
    </script>
</body>

</html>
