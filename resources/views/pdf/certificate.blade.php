<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'DejaVu Serif', Georgia, serif;
        background: #fff;
        width: 297mm;
        height: 210mm;
        overflow: hidden;
    }
    .page {
        width: 297mm;
        height: 210mm;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
    }
    /* Outer border */
    .border-outer {
        position: absolute;
        inset: 10mm;
        border: 3px solid #1e3a5f;
    }
    /* Inner border */
    .border-inner {
        position: absolute;
        inset: 13mm;
        border: 1px solid #b8965a;
    }
    /* Corner ornaments */
    .corner {
        position: absolute;
        width: 20mm;
        height: 20mm;
        font-size: 28px;
        color: #b8965a;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .corner-tl { top: 8mm; left: 8mm; }
    .corner-tr { top: 8mm; right: 8mm; }
    .corner-bl { bottom: 8mm; left: 8mm; }
    .corner-br { bottom: 8mm; right: 8mm; }

    .content {
        position: relative;
        text-align: center;
        padding: 0 30mm;
        z-index: 10;
    }
    .logo {
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 13pt;
        font-weight: bold;
        color: #1e3a5f;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 3mm;
    }
    .divider {
        width: 80mm;
        height: 1px;
        background: linear-gradient(to right, transparent, #b8965a, transparent);
        margin: 3mm auto;
    }
    .cert-title {
        font-size: 26pt;
        color: #1e3a5f;
        letter-spacing: 2px;
        font-variant: small-caps;
        margin: 4mm 0 2mm;
    }
    .cert-subtitle {
        font-size: 10pt;
        color: #666;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 6mm;
    }
    .presented-to {
        font-size: 10pt;
        color: #888;
        letter-spacing: 1px;
        margin-bottom: 2mm;
    }
    .student-name {
        font-size: 28pt;
        color: #b8965a;
        font-style: italic;
        margin: 2mm 0 4mm;
        font-family: 'DejaVu Serif', Georgia, serif;
    }
    .completion-text {
        font-size: 10pt;
        color: #555;
        line-height: 1.6;
        margin-bottom: 3mm;
    }
    .course-name {
        font-size: 16pt;
        color: #1e3a5f;
        font-weight: bold;
        margin: 2mm 0 5mm;
    }
    .footer {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-top: 8mm;
        padding: 0 10mm;
    }
    .sig-block {
        text-align: center;
        width: 55mm;
    }
    .sig-line {
        border-bottom: 1px solid #333;
        margin-bottom: 2mm;
        height: 8mm;
    }
    .sig-label {
        font-size: 8pt;
        color: #555;
        letter-spacing: 1px;
    }
    .cert-no {
        font-size: 7pt;
        color: #aaa;
        text-align: center;
        margin-top: 4mm;
        letter-spacing: 1px;
    }
    .seal {
        width: 20mm;
        height: 20mm;
        border: 2px solid #b8965a;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #b8965a;
        margin: 0 auto;
    }
</style>
</head>
<body>
<div class="page">
    <!-- Borders -->
    <div class="border-outer"></div>
    <div class="border-inner"></div>

    <!-- Corner ornaments -->
    <div class="corner corner-tl">✦</div>
    <div class="corner corner-tr">✦</div>
    <div class="corner corner-bl">✦</div>
    <div class="corner corner-br">✦</div>

    <!-- Main content -->
    <div class="content">
        <div class="logo">EduNest</div>
        <div class="divider"></div>

        <div class="cert-title">Certificate of Completion</div>
        <div class="cert-subtitle">This is to proudly certify that</div>

        <div class="presented-to">presented to</div>
        <div class="student-name">{{ $certificate->student->name }}</div>

        <div class="completion-text">
            has successfully completed the course
        </div>
        <div class="course-name">{{ $certificate->course->title }}</div>
        <div class="completion-text">
            Issued on {{ $certificate->issued_at->format('F d, Y') }}
        </div>

        <div class="footer">
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-label">{{ $certificate->course->teacher->name ?? 'Instructor' }}</div>
                <div class="sig-label" style="color:#aaa">Course Instructor</div>
            </div>

            <div class="sig-block">
                <div class="seal">🎓</div>
                <div class="cert-no">No. {{ $certificate->certificate_no }}</div>
            </div>

            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-label">EduNest Platform</div>
                <div class="sig-label" style="color:#aaa">Authorized Signatory</div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
