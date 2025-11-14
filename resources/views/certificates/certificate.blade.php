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
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        .certificate-container {
            position: relative;
            width: auto;
            display: inline-block;
            background: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            page-break-after: always;
            margin-bottom: 40px;
        }

        .certificate-container:last-child {
            page-break-after: auto;
        }

        .certificate-image {
            width: 1400px;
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
            margin-top: -30px;
            padding: 20px;
        }

        .certificate-title {
            font-size: 28px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 20px;
            margin-top: -30px;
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

        .continuation-page .content-overlay {
            margin-top: -120px;
        }

        .continuation-header {
            display: none;
        }

        /* PDF Button Styling */
        .pdf-controls {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            gap: 10px;
        }

        .pdf-button {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pdf-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .pdf-button:active {
            transform: translateY(0);
        }

        .pdf-button:disabled {
            background: #94a3b8;
            cursor: not-allowed;
            transform: none;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }

        .loading-overlay.active {
            display: flex;
        }

        .loading-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
        }

        .spinner {
            border: 4px solid #f3f4f6;
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .certificate-container {
                box-shadow: none;
                margin-bottom: 0;
            }

            .center-wrapper {
                gap: 0;
            }

            .waste-table tbody tr:hover {
                background-color: transparent;
            }

            .pdf-controls {
                display: none;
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
    <!-- PDF Controls -->
    <div class="pdf-controls">
        <button id="downloadPdfBtn" class="pdf-button">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path
                    d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z" />
                <path
                    d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z" />
            </svg>
            Download Certificate
        </button>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-content">
            <div class="spinner"></div>
            <p style="color: #1e3a8a; font-weight: 600; margin: 0;">Generating PDF...</p>
            <p style="color: #64748b; font-size: 14px; margin-top: 8px;">Please wait</p>
        </div>
    </div>

    <div class="center-wrapper" id="certificatePages">
        <!-- Pages will be dynamically generated here -->
    </div>

    <!-- Include required libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        const wasteCollection = @json($data);
        const companyName = "{{ $companyName }}";
        const monthName = "{{ $monthName }}";
        const site = "{{ $site ?? 'Takoradi' }}";
        const certificateNumber = "{{ $certificateNumber }}";
        const currentDate = "{{ date('jS F, Y') }}";
        const ROWS_PER_PAGE = 10;

        function createCertificatePage(isFirstPage, pageData, startIndex) {
            const container = document.createElement('div');
            container.className = 'certificate-container' + (isFirstPage ? '' : ' continuation-page');

            // Create the certificate image
            const img = document.createElement('img');
            img.src = "{{ asset('assets/images/certificate/certificate.png') }}";
            img.alt = "Certificate Template";
            img.className = "certificate-image";
            container.appendChild(img);

            // Add date and certificate number
            const dateDiv = document.createElement('div');
            dateDiv.style.cssText = 'position:absolute;top:872px;right:68px;font-size:20px;font-weight:bold;color:#060606;';
            dateDiv.textContent = currentDate;
            container.appendChild(dateDiv);

            const certNumDiv = document.createElement('div');
            certNumDiv.style.cssText =
                'position:absolute;top:913px;right:68px;font-size:20px;font-weight:bold;color:#060606;';
            certNumDiv.textContent = certificateNumber;
            container.appendChild(certNumDiv);

            const signatureDiv = document.createElement('div');
            signatureDiv.style.cssText =
                'position:absolute;top:800px;right:550px;font-size:20px;font-weight:bold;color:#060606;';
            const signatureImg = document.createElement('img');
            signatureImg.src = "{{ asset('assets/images/certificate/signature.jpeg') }}";
            signatureImg.alt = "Signature";
            signatureImg.style.cssText = 'width:150px;height:auto;';
            signatureDiv.appendChild(signatureImg);
            container.appendChild(signatureDiv);

            // Create content overlay
            const overlay = document.createElement('div');
            overlay.className = 'content-overlay';

            // Add header only on first page
            if (isFirstPage) {
                const header = document.createElement('div');
                header.className = 'certificate-header';
                header.innerHTML = `
                    <div class="certificate-title">CERTIFICATE OF DESTRUCTION</div>
                    <div class="certificate-description">
                        <div class="header1">This Certificate of treatment is issued to:</div><br>
                        <div class="header2"><strong>${companyName}</strong></div><br>
                        <div class="header3">For the treatment and disposal of waste in
                            <strong>${monthName}, ${new Date().getFullYear()}</strong>.
                        </div><br>
                        <div class="header4">The waste was transferred from <strong>${site}</strong>
                            to Zoil's site located at Nyankrom
                        </div>
                        <div class="header6">Shamma for treatment and disposal.</div><br>
                        <div class="header5">Below is the list of waste received and treatment given.</div>
                    </div>
                `;
                overlay.appendChild(header);
            }

            // Create table section
            const tableSection = document.createElement('div');
            tableSection.className = 'waste-table-section';

            const table = document.createElement('table');
            table.className = 'waste-table';

            // Table header
            const thead = document.createElement('thead');
            thead.innerHTML = `
                <tr>
                    <th>S/N</th>
                    <th>Waste Description</th>
                    <th>Quantity Received (kg)</th>
                    <th>Quantity Received (m³)</th>
                    <th>Treatment Option</th>
                </tr>
            `;
            table.appendChild(thead);

            // Table body
            const tbody = document.createElement('tbody');
            pageData.forEach((item, idx) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${startIndex + idx + 1}</td>
                    <td>${item.waste_type}</td>
                    <td>${item.total_kg.toFixed(2)}</td>
                    <td>${item.total_m3.toFixed(2)}</td>
                    <td>${item.treatment_option}</td>
                `;
                tbody.appendChild(row);
            });
            table.appendChild(tbody);

            tableSection.appendChild(table);
            overlay.appendChild(tableSection);

            container.appendChild(overlay);
            return container;
        }

        function generateCertificates() {
            const pagesContainer = document.getElementById('certificatePages');
            pagesContainer.innerHTML = '';

            // Split data into chunks of ROWS_PER_PAGE
            for (let i = 0; i < wasteCollection.length; i += ROWS_PER_PAGE) {
                const pageData = wasteCollection.slice(i, i + ROWS_PER_PAGE);
                const isFirstPage = i === 0;
                const page = createCertificatePage(isFirstPage, pageData, i);
                pagesContainer.appendChild(page);
            }
        }

        async function generatePDF() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            const downloadBtn = document.getElementById('downloadPdfBtn');

            try {
                // Show loading overlay
                loadingOverlay.classList.add('active');
                downloadBtn.disabled = true;

                // Get all certificate pages
                const pages = document.querySelectorAll('.certificate-container');

                // Initialize jsPDF (A4 landscape to accommodate wide certificates)
                const {
                    jsPDF
                } = window.jspdf;
                const pdf = new jsPDF({
                    orientation: 'landscape',
                    unit: 'mm',
                    format: 'a4'
                });

                // Process each page
                for (let i = 0; i < pages.length; i++) {
                    const page = pages[i];

                    // Convert page to canvas
                    const canvas = await html2canvas(page, {
                        scale: 2,
                        useCORS: true,
                        logging: false,
                        backgroundColor: '#ffffff'
                    });

                    const imgData = canvas.toDataURL('image/png');

                    // Calculate dimensions to fit A4 landscape
                    const imgWidth = 297; // A4 width in mm (landscape)
                    const imgHeight = (canvas.height * imgWidth) / canvas.width;

                    // Add new page if not the first page
                    if (i > 0) {
                        pdf.addPage();
                    }

                    // Add image to PDF
                    pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
                }

                // Generate filename with date and certificate number
                const filename =
                    `Certificate_${certificateNumber.replace(/\//g, '-')}_${new Date().toISOString().split('T')[0]}.pdf`;

                // Save the PDF
                pdf.save(filename);

            } catch (error) {
                console.error('Error generating PDF:', error);
                alert('Failed to generate PDF. Please try again.');
            } finally {
                // Hide loading overlay
                loadingOverlay.classList.remove('active');
                downloadBtn.disabled = false;
            }
        }

        // Event listener for PDF download button
        document.getElementById('downloadPdfBtn').addEventListener('click', generatePDF);

        // Generate certificates on page load
        document.addEventListener('DOMContentLoaded', function() {
            generateCertificates();
        });
    </script>
</body>

</html>
