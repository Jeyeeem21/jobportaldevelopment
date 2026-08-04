<!DOCTYPE html>
<html><body style="margin:0;background:#f1f5f9;font-family:Arial,sans-serif">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 15px"><tr><td align="center">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:white;border-radius:24px;overflow:hidden">
<tr><td style="background:#0a1e4d;color:white;padding:30px;text-align:center;font-size:24px;font-weight:bold">{{ config('app.name','JobPortal') }}</td></tr>
<tr><td style="padding:35px;color:#334155">
<h2>Hello {{ $userName }},</h2>
<p>Use this OTP to reset your password:</p>
<div style="margin:25px 0;padding:22px;background:#f5f3ff;border-radius:18px;text-align:center;font-size:38px;font-weight:bold;letter-spacing:10px;color:#7c3aed">{{ $otp }}</div>
<p>This code expires in <strong>{{ $expiresInMinutes }} minutes</strong> and can only be used once.</p>
<p>If you did not request this reset, ignore this email.</p>
</td></tr></table></td></tr></table></body></html>
