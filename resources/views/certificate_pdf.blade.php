<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 0px;
        }
        body {
            margin: 0px;
            font-family: 'Helvetica', sans-serif;
            color: #1a202c;
        }
        .certificate-container {
            position: relative;
            width: 100%;
            height: 100%;
        }
        .background-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        
        /* Kontainer Utama Teks */
        .content {
            position: absolute;
            width: 100%;
            /* Atur top ini (misal 58-62%) agar Nama pas di garis emas */
            top: 40%; 
            text-align: center;
        }

        .intro-text {
            font-size: 16pt;
            margin-bottom: 5px;
        }

        .name {
            font-size: 52pt;
            font-weight: bold;
            text-transform: uppercase;
            /* Jarak ini menjaga agar teks di bawah nama tidak menempel ke garis */
            margin-bottom: 35px; 
            color: #1a202c;
        }

        .main-paragraph {
            font-size: 14pt;
            color: #2d3748;
            padding: 0 100px;
            line-height: 1.5;
            margin-top: 10px;
        }

        .course-name {
            font-weight: bold;
            font-size: 18pt;
            color: #1a202c;
            display: block;
            margin: 10px 0;
        }

        .date-box {
            margin-top: 25px;
            font-size: 13pt;
        }

        /* Nomor Verifikasi di pojok kanan bawah */
        .cert-number {
            position: absolute;
            bottom: 60px; 
            right: 65px;
            font-size: 10pt;
            color: #333;
            font-family: 'Courier', monospace;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="background-image">
            <img src="{{ public_path('images/e-certificate PLN SC.png') }}" style="width: 100%; height: 100%;">
        </div>
        
        <div class="content">
            
            <div class="name">{{ $name }}</div>
            
            <div class="main-paragraph">
                Atas keberhasilannya dalam menyelesaikan program pelatihan:<br>
                <span class="course-name">{{ $course }}</span>
                Yang diselenggarakan secara daring. Selama mengikuti pelatihan ini, yang bersangkutan dinyatakan telah memenuhi seluruh standar kompetensi dan ujian akhir yang ditetapkan.
            </div>
            
            <div class="date-box">
                Issued on: {{ $date }}
            </div>
        </div>

        <div class="cert-number">
            Verification No: {{ $cert_no }}
        </div>
    </div>
</body>
</html>