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
            width: 1000px;
            height: auto;
            background: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .certificate-image {
            width: 100%;
            height: auto;
            display: block;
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
        }
    </style>
</head>

<body>
    <div class="center-wrapper">
        <div class="certificate-container">
            <!-- Background Certificate Image -->
            <img src="{{ asset('assets/images/certificate/certificate.png') }}" alt="Certificate Template"
                class="certificate-image" id="certImage">

            <!-- Row 1: Food waste -->
            <p style="position:absolute;top:55%;left:50%;white-space:nowrap;font-size:14px;font-weight:bold;color:#000;">
                54
            </p>
            <p
                style="position:absolute;top:54.8%;left:62%;white-space:nowrap;font-size:14px;font-weight:normal;color:#000;">
                Disposal at landfill site
            </p>

            <!-- Row 2: General waste -->
            <p
                style="position:absolute;top:57.8%;left:50%;white-space:nowrap;font-size:14px;font-weight:bold;color:#000;">
                300
            </p>
            <p
                style="position:absolute;top:57.8%;left:62%;white-space:nowrap;font-size:14px;font-weight:normal;color:#000;">
                Disposal at landfill site
            </p>

            <!-- Row 3: Plastic waste -->
            <p
                style="position:absolute;top:60.1%;left:50%;white-space:nowrap;font-size:14px;font-weight:bold;color:#000;">
                81
            </p>
            <p
                style="position:absolute;top:60.1%;left:62%;white-space:nowrap;font-size:14px;font-weight:normal;color:#000;">
                Recycling
            </p>

            <!-- Row 4: Paper waste -->
            <p
                style="position:absolute;top:62.8%;left:50%;white-space:nowrap;font-size:14px;font-weight:bold;color:#000;">
                14
            </p>
            <p
                style="position:absolute;top:62.8%;left:62%;white-space:nowrap;font-size:14px;font-weight:normal;color:#000;">
                Recycling
            </p>

            <!-- Certificate Number -->
            <p
                style="position:absolute;top:81.5%;left:10%;white-space:nowrap;font-size:14px;font-weight:bold;color:#000;">
                WDC/25/006
            </p>

            <!-- Date -->
            <p
                style="position:absolute;top:81.5%;right:10%;white-space:nowrap;font-size:14px;font-weight:bold;color:#000;">
                21st July, 2025
            </p>

            <!-- Certifier Name -->
            <p style="position:absolute;top:87.5%;left:22%;white-space:nowrap;font-size:14px;color:#000;">
                Matilda Nduro
            </p>

            <!-- Designation -->
            <p style="position:absolute;top:87.5%;left:47%;white-space:nowrap;font-size:14px;color:#000;">
                Ass. Process Supervisor
            </p>
        </div>
    </div>
</body>

</html>
