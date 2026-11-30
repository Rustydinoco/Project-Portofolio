<?php

return [
    'profile' => [
        'name' => env('PORTFOLIO_OWNER_NAME', 'Nama Lengkap Kamu'),
        'tag' => 'INTERNSHIP CANDIDATE // BUILDER',
        'role' => [
            'id' => 'Mahasiswa Aktif · Sistem Web, Infrastruktur & Applied ML',
            'en' => 'Undergraduate Builder · Web Systems, Infrastructure & Applied ML',
        ],
        'headline' => [
            'id' => 'Bukan sekadar klaim di CV—coba langsung sistem yang aku bangun.',
            'en' => 'Not just claims on a CV—test the live systems I build.',
        ],
        'bio' => [
            'id' => 'Terbiasa menjembatani analisa kritis, implementasi teknis, dan komunikasi tim—mulai dari deploy aplikasi UKM di Azure, membangun lab URL shortener dengan RabbitMQ, hingga model prediksi saham berbasis XGBoost & Retrieval-Augmented Forecasting.',
            'en' => 'Focused on bridging critical analysis, hands-on engineering, and clear team communication—from deploying a student organization app on Azure, building a RabbitMQ URL shortener lab, to training an XGBoost + Retrieval-Augmented Forecasting stock predictor.',
        ],
        'links' => [
            'github' => env('PORTFOLIO_GITHUB_URL', 'https://github.com/username-kamu'),
            'linkedin' => env('PORTFOLIO_LINKEDIN_URL', 'https://linkedin.com/in/username-kamu'),
            'email' => env('PORTFOLIO_EMAIL', 'email.kamu@example.com'),
        ],
        'cv_path' => public_path('cv/cv.pdf'),
    ],

    'projects' => [
        [
            'key' => 'ukm_app',
            'type' => 'web',
            'url' => env('PORTFOLIO_UKM_URL', ''),
            'repo_slug' => '',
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
                'id' => 'Membantu organisasi kemahasiswaan (UKM) mengaktifkan kembali aplikasi web open-source warisan alumni agar pengurus bisa mengelola operasional secara online, aman, dan stabil tanpa biaya lisensi tambahan.',
                'en' => 'Helped a student organization bring an alumni-built open-source web application back into reliable production so officers can manage operations online securely without licensing overhead.',
            ],
            'tech_summary' => [
                'id' => 'Melakukan provisioning server di Microsoft Azure, konfigurasi reverse proxy Nginx untuk memisahkan routing landing page dan back office, hardening akses via SSH key, serta otomasi sertifikat HTTPS/SSL.',
                'en' => 'Provisioned a Microsoft Azure VM, configured Nginx reverse proxy routing for both the public landing page and back office, hardened remote administration via SSH keys, and configured HTTPS/SSL certificates.',
            ],
            'impact' => [
                'id' => 'Live di produksi & dipakai operasional pengurus UKM',
                'en' => 'Live in production & used for student org operations',
            ],
            'stack' => ['Microsoft Azure', 'Nginx', 'SSH', 'SSL/TLS', 'Linux'],
        ],
        [
            'key' => 'stock_predictor',
            'type' => 'streamlit',
            'url' => env('PORTFOLIO_STREAMLIT_URL', ''),
            'repo_slug' => '',
            'year' => '2025',
            'badge' => [
                'id' => 'ANALISA & APPLIED ML',
                'en' => 'ANALYTICS & APPLIED ML',
            ],
            'title' => [
                'id' => 'Stock Predictor — XGBoost & Retrieval-Augmented Forecasting',
                'en' => 'Stock Predictor — XGBoost & Retrieval-Augmented Forecasting',
            ],
            'hr_summary' => [
                'id' => 'Membangun aplikasi analisa prediksi pergerakan saham yang menggabungkan data historis dengan konteks pola masa lalu yang paling relevan, lalu menyajikannya dalam antarmuka interaktif yang mudah dicoba.',
                'en' => 'Built an interactive stock forecasting app that combines historical market indicators with similar historical market patterns, deployed as a live web app anyone can explore.',
            ],
            'tech_summary' => [
                'id' => 'Menggabungkan gradient boosting (XGBoost) dengan pendekatan Retrieval-Augmented Forecasting (RAF) untuk menarik konteks window historis yang paling mirip sebelum inferensi, lalu di-deploy sebagai aplikasi web di Streamlit.',
                'en' => 'Combined gradient boosting (XGBoost) with Retrieval-Augmented Forecasting (RAF) to retrieve analogous historical market windows as features prior to inference, deployed on Streamlit.',
            ],
            'impact' => [
                'id' => 'Model aktif & bisa dieksplorasi langsung lewat Streamlit',
                'en' => 'Active model accessible interactively via Streamlit',
            ],
            'stack' => ['Python', 'XGBoost', 'Retrieval-Augmented Forecasting', 'Streamlit'],
        ],
        [
            'key' => 'url_shortener',
            'type' => 'github',
            'url' => '',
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
                'id' => 'Merancang sistem pemendek tautan yang mampu mencatat lonjakan kunjungan tanpa memperlambat waktu buka link pengguna. Versi demo ringannya bisa langsung kamu coba di Mini-Lab di bawah.',
                'en' => 'Designed a link-shortening system that records traffic spikes without slowing down link redirects for end users. You can test a simplified interactive demo directly in the Mini-Lab below.',
            ],
            'tech_summary' => [
                'id' => 'Dibangun dengan Python dan RabbitMQ sebagai message broker untuk memisahkan proses redirect (latency rendah) dari proses logging & agregasi trafik (asynchronous worker). Demo di halaman ini adalah edisi ringan Laravel + PostgreSQL.',
                'en' => 'Built with Python and RabbitMQ as a message broker to decouple low-latency HTTP redirects from asynchronous traffic logging and aggregation. The interactive Mini-Lab below is a simplified Laravel + PostgreSQL edition.',
            ],
            'impact' => [
                'id' => 'Arsitektur event-driven di GitHub + demo interaktif di web ini',
                'en' => 'Event-driven architecture on GitHub + live demo on this page',
            ],
            'stack' => ['Python', 'RabbitMQ', 'Async Workers', 'Traffic Analytics'],
        ],
    ],
];
