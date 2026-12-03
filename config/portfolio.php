<?php

return [
    'profile' => [
        'name' => env('PORTFOLIO_OWNER_NAME', 'Nama Lengkap Kamu'),
        'tag' => 'INTERNSHIP CANDIDATE // BUILDER',
        'role' => [
            'id' => 'Mahasiswa Aktif · Web, Infrastruktur Server & Applied ML',
            'en' => 'Undergraduate · Web Systems, Server Infrastructure & Applied ML',
        ],
        'headline' => [
            'id' => 'Web portofolio interaktif: cek langsung project dan mini-lab yang aku bangun.',
            'en' => 'Interactive portfolio: inspect my deployed projects and test the live mini-lab.',
        ],
        'bio' => [
            'id' => 'Mahasiswa aktif yang fokus di pengembangan web, infrastruktur server, dan machine learning. Pengalaman terbaruku meliputi deploy aplikasi UKM di Azure, membuat lab URL shortener dengan Python dan RabbitMQ, serta eksperimen prediksi saham memakai XGBoost dan Retrieval-Augmented Forecasting.',
            'en' => 'Undergraduate working on web development, server infrastructure, and applied machine learning. My recent work covers deploying a student organization app on Azure, building a Python and RabbitMQ URL shortener lab, and running stock forecasting experiments with XGBoost and Retrieval-Augmented Forecasting.',
        ],
        'links' => [
            'github' => env('PORTFOLIO_GITHUB_URL', 'https://github.com/username-kamu'),
            'linkedin' => env('PORTFOLIO_LINKEDIN_URL', 'https://linkedin.com/in/username-kamu'),
            'email' => env('PORTFOLIO_EMAIL', 'email.kamu@example.com'),
        ],
        'site_url' => rtrim((string) env('PORTFOLIO_SITE_URL', 'https://bilalachmad.my.id'), '/'),
        'repo_url' => env('PORTFOLIO_SELF_REPO', 'https://github.com/Rustydinoco/Project-Portofolio'),
        'cv_path' => public_path('cv/cv.pdf'),
        'photo_path' => env('PORTFOLIO_PHOTO_PATH', 'images/profile.jpg'),
        'pixel_photo_path' => env('PORTFOLIO_PIXEL_PHOTO_PATH', 'images/profile-pixel.jpg'),
        'education' => [
            'university' => 'UPN "Veteran" Jawa Timur',
            'gpa' => '3.86/4.0',
            'faculty' => [
                'id' => 'Fakultas Ilmu Komputer ',
                'en' => 'Faculty of Computer Science ',
            ],
            'major' => [
                'id' => 'Program Studi Informatika',
                'en' => 'Informatics',
            ],
            'period' => [
                'id' => '2024 sampai Sekarang (Semester 5)',
                'en' => '2024 to Present (Semester 5)',
            ],
            'notes' => [
                'id' => [
                    'Aktif membangun project web, deployment server di Azure, dan eksperimen machine learning.',
                    'Terbiasa bekerja dengan tim dalam pengelolaan aplikasi organisasi kampus.',
                ],
                'en' => [
                    'Actively building web apps, server deployments on Azure, and applied machine learning projects.',
                    'Experienced collaborating with student teams to run campus organization software.',
                ],
            ],
        ],
        'work_experience' => [
            [
                'role' => [
                    'id' => 'Application Developer Intern',
                    'en' => 'Application Developer Intern',
                ],
                'company' => [
                    'id' => 'PT.Semen Indonesia Logistik',
                    'en' => 'PT.Semen Indonesia Logistik',
                ],
                'period' => [
                    'id' => 'Agustus 2026 sampai Desember 2026',
                    'en' => 'August 2026 to December 2026',
                ],
                'highlights' => [
                    'id' => [
                        'Mengembangkan dan membuat konfigurasi aplikasi General Service "ServiceHub" PT.Semen Indonesia Logistik',
                        'Mendevelop aplikasi web berbasis Laravel dan Filament, serta menambahkan fitur baru sesuai kebutuhan bisnis.',
                    ],
                    'en' => [
                        'Developed and configured the General Service "ServiceHub" application for PT.Semen Indonesia Logistik',
                        'Developed web applications based on Laravel and Filament, and added new features according to business needs.',
                    ],
                ],
            ],
        ],
        'organization_experience' => [
            [
                'role' => [
                    'id' => 'Ketua Umum',
                    'en' => 'President',
                ],
                'organization' => [
                    'id' => 'UKM Marching Band "Gita Widya Agni" UPN "Veteran" Jawa Timur',
                    'en' => 'UPN "Veteran" Jawa Timur Marching Band Student Organization "Gita Widya Agni"',
                ],
                'period' => [
                    'id' => '2026',
                    'en' => '2026',
                ],
                'highlights' => [
                    'id' => [
                        'Membawa kembali landing page dan back office open-source buatan alumni agar bisa diakses online di Azure.',
                        'Mengatur Nginx reverse proxy, akses SSH, dan sertifikat SSL untuk operasional harian pengurus.',
                    ],
                    'en' => [
                        'Brought an alumni-built open-source landing page and back office back online on Azure.',
                        'Configured Nginx reverse proxy, SSH access, and SSL certificates for daily officer operations.',
                    ],
                ],
            ],
        ],
        'certifications' => [
            [
                'title' => 'Memulai Pemrograman dengan Python',
                'issuer' => 'Dicoding',
                'code' => '1RXY2023QXVM',
            ],
            [
                'title' => 'Belajar Dasar Visualisasi Data',
                'issuer' => 'Dicoding',
                'code' => 'KEXLY9170ZG2',
            ],
            [
                'title' => 'Belajar Dasar AI',
                'issuer' => 'Dicoding',
                'code' => 'QLZ93K5MDZ5D',
            ],
        ],
        'skills' => [
            'Web & Backend' => ['Laravel', 'Filament', 'PHP', 'MySQL', 'PostgreSQL', 'JavaScript', 'FastAPI', 'Streamlit', 'REST API'],
            'Cloud, Server & Messaging' => ['Microsoft Azure', 'Nginx', 'Linux', 'SSH', 'SSL/TLS', 'Docker', 'RabbitMQ', 'Async Workers'],
            'Data & Applied ML' => ['Python', 'XGBoost', 'Retrieval-Augmented Forecasting', 'Scikit-Learn', 'PyTorch', 'NLP (SLMs)'],
        ],
    ],

    'projects' => [
        [
            'key' => 'ukm_app',
            'type' => 'web',
            'url' => env('PORTFOLIO_UKM_URL', ''),
            'repo_slug' => env('PORTFOLIO_UKM_REPO', ''),
            'year' => '2025',
            'badge' => [
                'id' => 'INFRA & KOLABORASI',
                'en' => 'INFRA & TEAMWORK',
            ],
            'title' => [
                'id' => 'Deployment Aplikasi Open-Source UKM (Landing Page & Back Office)',
                'en' => 'Student Org Open-Source App Deployment (Landing Page & Back Office)',
            ],
            'hr_summary' => [
                'id' => 'Membantu pengurus UKM menjalankan kembali aplikasi web open-source buatan alumni agar operasional harian bisa diakses lewat domain sendiri tanpa biaya lisensi.',
                'en' => 'Helped student organization officers bring an alumni-built open-source web app back online on their own domain without licensing costs.',
            ],
            'tech_summary' => [
                'id' => 'Menyiapkan server di Microsoft Azure, mengatur Nginx sebagai reverse proxy untuk memisahkan landing page dan back office, mengamankan akses server lewat SSH key, lalu memasang sertifikat HTTPS/SSL.',
                'en' => 'Provisioned a Microsoft Azure VM, set up Nginx reverse proxy routing for the landing page and back office, restricted remote access to SSH keys, and configured HTTPS/SSL certificates.',
            ],
            'impact' => [
                'id' => 'Aktif di produksi dan dipakai pengurus UKM',
                'en' => 'Running in production for student org operations',
            ],
            'stack' => ['Microsoft Azure', 'Nginx', 'SSH', 'SSL/TLS', 'Linux'],
        ],
        [
            'key' => 'stock_predictor',
            'type' => 'streamlit',
            'url' => env('PORTFOLIO_STREAMLIT_URL', ''),
            'repo_slug' => env('PORTFOLIO_STREAMLIT_REPO', ''),
            'year' => '2025',
            'badge' => [
                'id' => 'ANALISA & APPLIED ML',
                'en' => 'ANALYTICS & APPLIED ML',
            ],
            'title' => [
                'id' => 'Stock Predictor (XGBoost & Retrieval-Augmented Forecasting)',
                'en' => 'Stock Predictor (XGBoost & Retrieval-Augmented Forecasting)',
            ],
            'hr_summary' => [
                'id' => 'Membuat aplikasi prediksi pergerakan saham di Streamlit yang memakai data historis dan pola periode sebelumnya sebagai pembanding.',
                'en' => 'Built a stock forecasting app on Streamlit that uses historical market data alongside similar past periods for comparison.',
            ],
            'tech_summary' => [
                'id' => 'Menggabungkan XGBoost dengan Retrieval-Augmented Forecasting (RAF) untuk mengambil window historis yang paling mirip sebagai fitur tambahan sebelum inferensi, lalu di-deploy di Streamlit.',
                'en' => 'Combined XGBoost with Retrieval-Augmented Forecasting (RAF) to pull similar historical market windows as extra features before inference, then deployed the app on Streamlit.',
            ],
            'impact' => [
                'id' => 'Bisa dicoba langsung lewat Streamlit',
                'en' => 'Live and testable on Streamlit',
            ],
            'stack' => ['Python', 'XGBoost', 'Retrieval-Augmented Forecasting', 'Streamlit'],
        ],
        [
            'key' => 'url_shortener',
            'type' => 'github',
            'url' => 'https://github.com/Rustydinoco/Url_Shortener_Lab',
            'repo_slug' => env('PORTFOLIO_GITHUB_REPO', ''),
            'year' => '2025',
            'badge' => [
                'id' => 'SISTEM & PEMANTAUAN TRAFIK',
                'en' => 'SYSTEMS & TRAFFIC TELEMETRY',
            ],
            'title' => [
                'id' => 'URL Shortener Lab dengan RabbitMQ Traffic Monitoring',
                'en' => 'URL Shortener Lab with RabbitMQ Traffic Monitoring',
            ],
            'hr_summary' => [
                'id' => 'Membuat sistem pemendek tautan yang mencatat statistik kunjungan di belakang layar supaya waktu buka link tetap cepat. Versi demo ringannya bisa langsung dicoba di Mini-Lab di bawah.',
                'en' => 'Built a link shortener that records visit statistics in the background so redirects stay fast. A lighter demo version is live in the Mini-Lab below.',
            ],
            'tech_summary' => [
                'id' => 'Dibangun dengan Python dan RabbitMQ agar redirect tetap ringan sementara pencatatan dan rekap klik diproses worker secara asynchronous. Demo di halaman ini memakai versi lebih sederhana dengan Laravel dan PostgreSQL.',
                'en' => 'Built with Python and RabbitMQ so HTTP redirects stay lightweight while asynchronous workers handle click logging and aggregation. The Mini-Lab on this page runs a simpler Laravel and PostgreSQL edition.',
            ],
            'impact' => [
                'id' => 'Kode Python + RabbitMQ di GitHub dan demo aktif di halaman ini',
                'en' => 'Python + RabbitMQ code on GitHub, plus a live demo below',
            ],
            'stack' => ['Python', 'RabbitMQ', 'Async Workers', 'Traffic Analytics'],
        ],
    ],
];
