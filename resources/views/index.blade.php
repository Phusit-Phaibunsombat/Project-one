<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบประชาสัมพันธ์หลักสูตรวิศวกรรมซอฟต์แวร์</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-color: #000000;
            --secondary-color: #333333;
            --accent-color: #666666;
            --light-color: #ffffff;
            --dark-color: #000000;
            --success-color: #000000;
            --info-color: #333333;
            --warning-color: #666666;
            --danger-color: #999999;
            --gray-100: #ffffff;
            --gray-200: #f8f8f8;
            --gray-300: #eeeeee;
            --gray-400: #dddddd;
            --gray-500: #cccccc;
            --gray-600: #999999;
            --gray-700: #666666;
            --gray-800: #333333;
            --gray-900: #000000;
        }
        
        body {
            font-family: 'Sarabun', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fb;
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        .top-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 12px 0;
            font-size: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 1.5rem;
            text-decoration: none;
        }
        
        .navbar-nav {
            display: flex;
            list-style: none;
        }
        
        .nav-item {
            margin: 0 15px;
        }
        
        .nav-link {
            color: var(--gray-700);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            padding: 8px 12px;
            border-radius: 6px;
        }
        
        .nav-link:hover {
            color: var(--primary-color);
            background-color: rgba(67, 97, 238, 0.1);
        }
        
        .hero-section {
            background: linear-gradient(135deg, #6c5ce7 0%, #5f3dc4 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .hero-subtitle {
            font-size: 1.5rem;
            font-weight: 300;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .hero-description {
            font-size: 1.2rem;
            margin-bottom: 40px;
            max-width: 700px;
            opacity: 0.95;
        }
        
        .btn-primary {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            color: var(--secondary-color);
        }
        
        .section {
            padding: 80px 0;
        }
        
        .section-light {
            background-color: white;
        }
        
        .section-gray {
            background-color: var(--gray-100);
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 15px;
            text-align: center;
            position: relative;
        }
        
        .section-title::after {
            content: "";
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--primary-color), var(--accent-color));
            border-radius: 2px;
        }
        
        .section-subtitle {
            text-align: center;
            color: var(--gray-600);
            font-size: 1.2rem;
            margin-bottom: 50px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
            border: none;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .card-img-top {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--dark-color);
        }
        
        .card-text {
            color: var(--gray-700);
            line-height: 1.7;
            margin-bottom: 20px;
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
        }
        
        .faculty-card {
            text-align: center;
            padding: 30px 20px;
        }
        
        .faculty-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary-color);
            margin: 0 auto 20px;
            transition: transform 0.3s ease;
        }
        
        .faculty-card:hover .faculty-img {
            transform: scale(1.05);
        }
        
        .faculty-name {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--dark-color);
        }
        
        .faculty-position {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }
        
        .faculty-contact {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .stats-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .footer {
            background: var(--dark-color);
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary-color);
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-link {
            margin-bottom: 12px;
        }
        
        .footer-link a {
            color: var(--gray-400);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-link a:hover {
            color: var(--accent-color);
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            margin-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: var(--gray-500);
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .section {
                padding: 50px 0;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }

        .top-header {
            background-color: #2c3e50;
            color: white;
            padding: 8px 0;
            font-size: 14px;
        }

        .hero-section {
            background: linear-gradient(135deg, #6c5ce7 0%, #5f3dc4 100%);
            color: white;
            padding: 80px 0;
            position: relative;
        }

        .hero-section::before {
            /* show a computer icon inside a rounded badge */
            content: '💻';
            position: absolute;
            top: 24px;
            right: 24px;
            width: 96px;
            height: 96px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            color: rgba(255,255,255,0.95);
            box-shadow: 0 8px 20px rgba(15,23,42,0.12);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 2rem;
            font-weight: 300;
            margin-bottom: 1rem;
            opacity: 0.9;
        }

        .hero-description {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.8;
        }

        .btn-guide {
            background-color: white;
            color: #6c5ce7;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 500;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn-guide:hover {
            background-color: #f8f9fa;
            color: #5f3dc4;
            transform: translateY(-2px);
        }

        .content-section {
            padding: 60px 0;
            background-color: #f8f9fa;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 2rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #ffd32a 0%, #6c5ce7 100%);
            border-radius: 2px;
        }

        .info-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            height: 100%;
            border: 1px solid #000000;
        }

        .info-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1rem;
            font-family: 'Sarabun', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        
        footer a:hover {
            color: #6c5ce7;
            text-decoration: none;
        }
        
        footer ul li {
            line-height: 1.6;
            font-size: 0.9rem;
        }

        .info-item {
            margin-bottom: 1rem;
            font-size: 1rem;
            line-height: 1.6;
        }

        .info-label {
            font-weight: 600;
            color: #2c3e50;
        }

        .info-value {
            color: #6c757d;
        }
        
        .section-content {
            padding: 20px 0;
        }
        
        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }
        
        .video-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 2px solid #000000;
        }
        
        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .card-content {
            color: #6c757d;
            line-height: 1.6;
        }
        
        .btn-center {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-style: italic;
        }
        
        .section-alt {
            background-color: #f8f9fa;
        }
        
        .career-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 2px solid #000000;
        }
        
        .career-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .faculty-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }
        
        .faculty-position {
            min-height: 40px;
            display: flex;
            align-items: center;
        }
        
        .laboratory-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 2px solid #000000;
        }
        
        .laboratory-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        @media (max-width: 768px) {
            .card {
                flex: 1 1 100%;
            }
        }
    </style>
</head>

<body>
    
    
    <!-- Hero Section -->


    <section class="hero-section" style="background: linear-gradient(135deg, #000000 0%, #333333 100%); color: white;">
        <div class="container hero-content">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="hero-title" style="color: white;">หลักสูตรวิศวกรรมซอฟต์แวร์</h1>
                    <p class="hero-subtitle" style="color: #cccccc;">คณะวิศวกรรมศาสตร์และอุตสาหกรรม มหาวิทยาลัยราชภัฏนครปฐม</p>
                    <p class="hero-description" style="color: #eeeeee;">เตรียมความพร้อมสู่วงการเทคโนโลยีสารสนเทศด้วยหลักสูตรที่ทันสมัยและทักษะที่ตรงตามความต้องการของตลาดแรงงาน</p>
                    <a href="#about" class="btn-primary" style="background: white; color: black; border: 2px solid black;">เริ่มต้นเรียนรู้</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6">
                    <div class="stat-number">{{ $program->credits_required ?? '132' }}</div>
                    <div class="stat-label">หน่วยกิต</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number">4</div>
                    <div class="stat-label">ปีการศึกษา</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number">@if(isset($program) && !is_null($program->tuition_fee)){{ number_format($program->tuition_fee/1000, 0) }}K+@else 50K+ @endif</div>
                    <div class="stat-label">ค่าเล่าเรียน/ปี</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number">{{ $program->curriculum_year ?? '2565' }}</div>
                    <div class="stat-label">หลักสูตรปี</div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- About Section -->
    <section class="section section-light" id="about">
        <div class="container">
            <h2 class="section-title">เกี่ยวกับหลักสูตร</h2>
            <p class="section-subtitle">หลักสูตรวิศวกรรมซอฟต์แวร์ จัดการเรียนการสอนเพื่อผลิตบัณฑิตที่มีคุณภาพทางด้านวิศวกรรมซอฟต์แวร์</p>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">ข้อมูลหลักสูตร</h3>
                            <p class="card-text">หลักสูตรวิศวกรรมซอฟต์แวร์ เป็นหลักสูตรที่ออกแบบมาเพื่อตอบโจทย์ความต้องการของตลาดแรงงานในยุคดิจิทัล โดยเน้นการพัฒนาทักษะด้านการเขียนโปรแกรม การวิเคราะห์และออกแบบระบบซอฟต์แวร์ รวมถึงการจัดการโครงการซอฟต์แวร์</p>
                            <div class="info-item">
                                <strong>ชื่อปริญญา (ไทย):</strong> {{ $program->degree_th ?? '-' }}
                            </div>
                            <div class="info-item">
                                <strong>ชื่อปริญญา (อังกฤษ):</strong> {{ $program->degree_en ?? '-' }}
                            </div>
                            <div class="info-item">
                                <strong>จำนวนหน่วยกิตที่ต้องเรียน:</strong> {{ $program->credits_required ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">รายละเอียดการศึกษา</h3>
                            <p class="card-text">การเรียนการสอนในหลักสูตรเน้นการใช้ภาษาไทยและภาษาอังกฤษ เพื่อเตรียมความพร้อมให้นักศึกษาสามารถทำงานในสภาพแวดล้อมนานาชาติได้อย่างมั่นใจ</p>
                            <div class="info-item">
                                <strong>ภาษาที่ใช้ในการสอน:</strong> {{ $program->language_th ?? '-' }}
                            </div>
                            <div class="info-item">
                                <strong>ค่าลงทะเบียนต่อปี:</strong> 
                                @if(isset($program) && !is_null($program->tuition_fee))
                                {{ number_format($program->tuition_fee, 2) }} บาท
                                @else
                                -
                                @endif
                            </div>
                            <div class="info-item">
                                <strong>หลักสูตรปี:</strong> {{ $program->curriculum_year ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Faculty Members Section -->
    <section class="content-section" style="background-color: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">อาจารย์ประจำหลักสูตร</h2>
            
            <div class="faculty-container" style="display: flex; flex-wrap: wrap; gap: 1.5rem; justify-content: center;">
            @forelse($facultyMembers as $member)
                <div style="flex: 1; min-width: 220px; max-width: 250px; flex-basis: 220px;">
                    <div class="info-card text-center faculty-card" style="height: 100%; display: flex; flex-direction: column; padding: 25px 15px;">
                        <!-- Profile Image -->
                        <div style="margin-bottom: 15px;">
                            @if($member->image_path)
                                <img src="{{ asset($member->image_path) }}" alt="{{ $member->name_th }}" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 3px solid #6c5ce7; cursor: pointer;" class="faculty-image-clickable">
                            @else
                                <div style="width: 120px; height: 120px; border-radius: 50%; background: #6c5ce7; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.2rem;">
                                    {{ mb_substr($member->name_th, 0, 1, 'UTF-8') }}
                                </div>
                            @endif
                        </div>
                        
                        <div class="faculty-info" style="flex: 1; display: flex; flex-direction: column; justify-content: flex-start; text-align: center;">
                            <h3 class="info-title" style="font-size: 0.9rem; margin: 0 0 8px 0; flex: 1; display: flex; align-items: center; justify-content: center; word-break: break-word; overflow: hidden; max-height: 50px;">{{ $member->name_th }}</h3>
                            <p class="info-item faculty-position" style="font-size: 0.8rem; margin: 0 0 8px 0; color: #6c757d; height: auto; min-height: 45px; display: flex; align-items: center; justify-content: center; word-break: break-word; overflow: hidden; max-height: 60px;">{{ $member->position_th }}</p>
                            <p class="info-item faculty-email" style="font-size: 0.8rem; margin: 0 0 5px 0; color: #495057; word-break: break-all; text-align: center;">{{ $member->email }}</p>
                            <p class="info-item faculty-phone" style="font-size: 0.75rem; margin: 0; color: #6c757d; text-align: center;">{{ $member->phone }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">ยังไม่มีข้อมูลบุคลากร</p>
                </div>
            @endforelse
            </div>
            
        </div>
    </section>
    
    <!-- Career Opportunities Section -->
    <section class="content-section" style="background-color: #ffffff;">
        <div class="container">
            <h2 class="section-title">อาชีพหลังสำเร็จการศึกษา</h2>
            
            <div class="row g-4">
            @forelse($careerOpportunities as $opportunity)
                <div class="col-md-6 col-lg-3">
                    <div class="info-card text-center">
                        <h3 class="info-title">{{ $opportunity->title_th }}</h3>
                        <p class="info-item">{{ $opportunity->description_th }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">ยังไม่มีข้อมูลโอกาสในการทำงาน</p>
                </div>
            @endforelse
            </div>
            
            
        </div>
    </section>
    
    <!-- Activities Section -->
    <section class="content-section" style="background-color: #ffffff;">
        <div class="container">
            <h2 class="section-title">กิจกรรมเด่น</h2>
            
            <div class="row g-4 justify-content-center">
            @forelse($activities as $activity)
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="info-card text-center w-100" style="padding: 15px;">
                        @if($activity->image_path)
                            <div style="margin-bottom: 15px; overflow: hidden; border-radius: 8px; display: flex; justify-content: center; align-items: center;">
                                <img src="{{ $activity->image_path }}" alt="{{ $activity->title_th }}" style="width: 100%; height: 180px; object-fit: cover; cursor: pointer;" class="activity-image-clickable">
                            </div>
                        @endif
                        <h3 class="info-title">{{ $activity->title_th }}</h3>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">ยังไม่มีข้อมูลกิจกรรม</p>
                </div>
            @endforelse
            </div>
            
        </div>
    </section>
    
    <!-- Laboratories Section -->
    <section class="content-section" style="background-color: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">ห้องปฏิบัติการ</h2>
            
            <div class="row g-4">
            @forelse($laboratories as $lab)
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="info-card text-center w-100">
                        @if($lab->image_path)
                            <div style="margin-bottom: 15px; overflow: hidden; border-radius: 8px; display: flex; justify-content: center; align-items: center;">
                                <img src="{{ $lab->image_path }}" alt="{{ $lab->name_th }}" style="width: 100%; height: 180px; object-fit: cover; cursor: pointer;" class="laboratory-image-clickable">
                            </div>
                        @endif
                        <h3 class="info-title">{{ $lab->name_th }}</h3>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">ยังไม่มีข้อมูลห้องปฏิบัติการ</p>
                </div>
            @endforelse
            </div>
            
            
        </div>
    </section>
    
    <!-- Student Works Section -->
    <section class="content-section" style="background-color: #ffffff;">
        <div class="container">
            <h2 class="section-title">ผลงานนักศึกษา</h2>
            
            <div class="row g-4">
            @forelse($studentWorks as $work)
                <div class="col-lg-3 col-md-6 d-flex">
                    <div class="info-card text-center w-100">
                        @if($work->image_path)
                            <div style="margin-bottom: 15px; overflow: hidden; border-radius: 8px; display: flex; justify-content: center; align-items: center;">
                                <img src="{{ $work->image_path }}" alt="{{ $work->title_th }}" style="width: 100%; height: 180px; object-fit: cover; cursor: pointer;" class="studentwork-image-clickable">
                            </div>
                        @endif
                        <h3 class="info-title">{{ $work->title_th }}</h3>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">ยังไม่มีข้อมูลผลงานนักศึกษา</p>
                </div>
            @endforelse
            </div>
            
            
        </div>
    </section>
    
    
    
    <!-- Videos Section -->
    <section class="content-section" style="background-color: #ffffff;">
        <div class="container">
            <h2 class="section-title">วิดีโอแนะนำสาขา</h2>
            
            <div class="row g-4 justify-content-center">
            @forelse($videos as $video)
                <div class="col-lg-8 col-md-10">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h3 class="info-title" style="font-size: 0.9rem; margin: 10px 0 15px 0; font-family: 'Sarabun', sans-serif;">{{ $video->title_th }}</h3>
                        <div style="position: relative; padding-bottom: 56.25%; height: 0; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                            <iframe src="https://www.youtube.com/embed/jXyZb58_eMo" 
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none;"
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        </div>
                        <p class="info-item" style="font-size: 0.85rem; margin-top: 15px; text-align: center;">{{ $video->description_th }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">ยังไม่มีวิดีโอแนะนำ</p>
                </div>
            @endforelse
            </div>
            
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Lightbox Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" class="img-fluid" id="expandedImage" alt="Expanded view">
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background-color: #000000; color: white; padding: 30px 0; margin-top: 40px;">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 style="font-weight: 600; margin-bottom: 20px; position: relative; padding-bottom: 10px;">
                        หลักสูตรวิศวกรรมซอฟต์แวร์
                        <span style="position: absolute; bottom: 0; left: 0; width: 50px; height: 3px; background-color: #6c5ce7;"></span>
                    </h5>
                    <p style="line-height: 1.6; font-size: 0.9rem;">
                        หลักสูตรวิศวกรรมซอฟต์แวร์ สาขาวิชาวิศวกรรมซอฟต์แวร์<br>
                        คณะวิศวกรรมศาสตร์และอุตสาหกรรม<br>
                        มหาวิทยาลัยราชภัฏนครปฐม
                    </p>
                </div>
                
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 style="font-weight: 600; margin-bottom: 20px; position: relative; padding-bottom: 10px;">
                        ช่องทางการติดต่อ
                        <span style="position: absolute; bottom: 0; left: 0; width: 50px; height: 3px; background-color: #6c5ce7;"></span>
                    </h5>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="margin-bottom: 10px; display: flex; align-items: flex-start;">
                            <span style="margin-right: 10px;">📍</span>
                            <span>อาคาร 4 ชั้น 2 ภาควิชาวิศวกรรมซอฟต์แวร์ คณะวิศวกรรมศาสตร์และอุตสาหกรรม มหาวิทยาลัยราชภัฏนครปฐม ถนนสนามจันทร์ ตำบลสนามจันทร์ อำเภอเมือง จังหวัดนครปฐม 73000</span>
                        </li>
                        <li style="margin-bottom: 10px; display: flex; align-items: flex-start;">
                            <span style="margin-right: 10px;">📞</span>
                            <span>โทรศัพท์: 034-214-5XX</span>
                        </li>
                        <li style="margin-bottom: 10px; display: flex; align-items: flex-start;">
                            <span style="margin-right: 10px;">✉️</span>
                            <span>อีเมล: software@npru.ac.th</span>
                        </li>
                    </ul>
                </div>
                
                <div class="col-md-4">
                    <h5 style="font-weight: 600; margin-bottom: 20px; position: relative; padding-bottom: 10px;">
                        ติดตามเรา
                        <span style="position: absolute; bottom: 0; left: 0; width: 50px; height: 3px; background-color: #6c5ce7;"></span>
                    </h5>
                    <div style="display: flex; gap: 15px; margin-top: 15px;">
                        <a href="https://www.youtube.com/@senpru" target="_blank" style="display: inline-block; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s ease; background-color: #ff0000;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path fill="#ffffff" d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        </a>
                        <a href="https://www.facebook.com/softwarenpru" target="_blank" style="display: inline-block; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s ease; background-color: #1877f2;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path fill="#ffffff" d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                        </a>
                        <a href="https://pgm.npru.ac.th/se/" target="_blank" style="display: inline-block; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s ease; background-color: #2c3e50;">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnIaaOnMeRSglsuzM0B5qd00oMu3Q8b4OWPg&s" alt="Website" style="width: 24px; height: 24px; border-radius: 0;">
                        </a>
                    </div>
                </div>
            </div>
            
            <hr style="border-color: rgba(255,255,255,0.1); margin: 30px 0;">
            
            <div class="row">
                <div class="col-12 text-center">
                    <p style="margin: 0; font-size: 0.9rem; color: rgba(255,255,255,0.7);">
                        &copy; 2568 คณะวิศวกรรมศาสตร์และอุตสาหกรรม มหาวิทยาลัยราชภัฏนครปฐม. สงวนลิขสิทธิ์.
                    </p>
                    <p style="margin: 10px 0 0 0; font-size: 0.8rem; color: rgba(255,255,255,0.5);">
                        ออกแบบและพัฒนาโดย สาขาวิชาวิศวกรรมซอฟต์แวร์
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Function to open lightbox
        function openLightbox(imageSrc, title) {
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            document.getElementById('expandedImage').src = imageSrc;
            document.getElementById('imageModalLabel').textContent = title || '';
            modal.show();
        }
        
        // Add click event to all activity images
        document.querySelectorAll('.activity-image-clickable').forEach(img => {
            img.addEventListener('click', function() {
                openLightbox(this.src, this.alt);
            });
        });
        
        // Add click event to all laboratory images
        document.querySelectorAll('.laboratory-image-clickable').forEach(img => {
            img.addEventListener('click', function() {
                openLightbox(this.src, this.alt);
            });
        });
        
        // Add click event to all faculty images
        document.querySelectorAll('.faculty-image-clickable').forEach(img => {
            img.addEventListener('click', function() {
                openLightbox(this.src, this.alt);
            });
        });
        
        // Add click event to all student work images
        document.querySelectorAll('.studentwork-image-clickable').forEach(img => {
            img.addEventListener('click', function() {
                openLightbox(this.src, this.alt);
            });
        });
    </script>
</body>

</html>