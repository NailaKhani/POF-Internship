@extends('layouts.app')

@section('title', $title)

@section('content')
<style>
    .about-container { max-width: 900px; margin: 60px auto; padding: 0 30px; }
    .about-header { text-align: center; margin-bottom: 50px; }
    .about-header h1 {
        font-size: 2.5rem;
        background: linear-gradient(135deg, #00d4ff, #7b2ff7);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
    }
    .profile-card {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 16px;
        padding: 35px;
        margin-bottom: 30px;
    }
    .profile-card h2 { color: #00d4ff; margin-bottom: 20px; font-size: 1.3rem; }
    .info-row { display: flex; gap: 15px; margin-bottom: 12px; align-items: flex-start; }
    .info-label { color: #888; min-width: 120px; font-size: 0.9rem; }
    .info-value { color: #e0e0e0; font-size: 0.95rem; }
    .skills-list { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 5px; }
    .skill-badge {
        background: linear-gradient(135deg, rgba(0,212,255,0.15), rgba(123,47,247,0.15));
        border: 1px solid rgba(0,212,255,0.3);
        color: #00d4ff;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
    }
    .schedule-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px; }
    .schedule-item {
        background: rgba(255,255,255,0.03);
        border-left: 3px solid #7b2ff7;
        padding: 12px 15px;
        border-radius: 0 8px 8px 0;
    }
    .schedule-item .week { color: #7b2ff7; font-weight: 600; font-size: 0.85rem; }
    .schedule-item .topic { color: #ccc; font-size: 0.9rem; margin-top: 3px; }
</style>

<div class="about-container">
    <div class="about-header">
        <h1>👩‍💻 {{ $title }}</h1>
        <p style="color:#888;">POF Internship 2026 — POFIT Department</p>
    </div>

    <div class="profile-card">
        <h2>🎓 Intern Profile</h2>

        <div class="info-row">
            <span class="info-label">Name:</span>
            <span class="info-value">{{ $intern['name'] }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Role:</span>
            <span class="info-value">{{ $intern['role'] }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Department:</span>
            <span class="info-value">{{ $intern['department'] }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Duration:</span>
            <span class="info-value">{{ $intern['duration'] }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Skills:</span>
            <div class="skills-list">
                @foreach($intern['skills'] as $skill)
                    <span class="skill-badge">{{ $skill }}</span>
                @endforeach
            </div>
        </div>
    </div>

    <div class="profile-card">
        <h2>📅 Training Schedule</h2>
        <div class="schedule-grid">
            @foreach($schedule as $week => $topic)
            <div class="schedule-item">
                <div class="week">{{ $week }}</div>
                <div class="topic">{{ $topic }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
