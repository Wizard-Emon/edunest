<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; background: #fff; }
        .certificate {
            width: 297mm; height: 210mm;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
            color: #f1f5f9;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 40px;
            border: 8px solid #3b82f6;
            position: relative;
        }
        .logo { font-size: 32px; font-weight: bold; color: #60a5fa; margin-bottom: 8px; }
        .title { font-size: 44px; font-weight: bold; color: #fff; margin: 16px 0 8px; }
        .presented { font-size: 16px; color: #94a3b8; margin-bottom: 8px; }
        .name { font-size: 36px; font-weight: bold; color: #60a5fa; border-bottom: 2px solid #3b82f6; padding-bottom: 8px; margin: 8px 0 16px; }
        .course { font-size: 18px; color: #e2e8f0; margin-bottom: 4px; }
        .course strong { color: #fff; font-size: 22px; }
        .date { font-size: 13px; color: #64748b; margin-top: 24px; }
        .cert-no { position: absolute; bottom: 20px; right: 32px; font-size: 11px; color: #475569; }
        .corner { position: absolute; font-size: 48px; opacity: 0.1; }
        .tl { top: 16px; left: 16px; }
        .tr { top: 16px; right: 16px; }
        .bl { bottom: 16px; left: 16px; }
        .br { bottom: 16px; right: 16px; }
    </style>
</head>
<body>
<div class="certificate">
    <span class="corner tl">🎓</span>
    <span class="corner tr">🎓</span>
    <span class="corner bl">🎓</span>
    <span class="corner br">🎓</span>

    <div class="logo">🎓 EduNest</div>
    <div class="title">Certificate of Completion</div>
    <div class="presented">This is to certify that</div>
    <div class="name">{{ $student->name }}</div>
    <div class="course">has successfully completed the course</div>
    <div class="course"><strong>{{ $course->title }}</strong></div>
    <div class="date">Issued on {{ $issued_at->format('F j, Y') }} · Instructed by {{ $course->teacher->name }}</div>
    <div class="cert-no">Certificate No: {{ $certificate->certificate_no }}</div>
</div>
</body>
</html>
