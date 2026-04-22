<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">
<div style="max-width:600px; margin:0 auto; background:#1e293b; border-radius:12px; overflow:hidden; color:#f1f5f9;">
    <div style="background:linear-gradient(135deg,#3b82f6,#8b5cf6); padding:32px; text-align:center;">
        <h1 style="margin:0; font-size:28px; color:#fff;">🎓 EduNest</h1>
    </div>
    <div style="padding:32px;">
        <h2 style="margin-top:0; color:#f1f5f9;">Welcome to {{ $course->title }}!</h2>
        <p style="color:#94a3b8;">Hi {{ $user->name }},</p>
        <p style="color:#94a3b8;">You've successfully enrolled in <strong style="color:#f1f5f9;">{{ $course->title }}</strong>. Start learning today and track your progress on your dashboard.</p>
        <div style="text-align:center; margin:28px 0;">
            <a href="{{ config('app.url') }}/courses/{{ $course->slug }}"
               style="background:#3b82f6; color:#fff; padding:14px 28px; border-radius:8px; text-decoration:none; font-weight:600;">
                Start Learning →
            </a>
        </div>
        <p style="color:#64748b; font-size:13px; text-align:center;">EduNest — Learn Without Limits</p>
    </div>
</div>
</body>
</html>
