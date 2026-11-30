---
title: Bilal.sys Portfolio
emoji: 👾
colorFrom: teal
colorTo: yellow
sdk: docker
app_port: 7860
pinned: false
---

# Bilal.sys — Internship Portfolio

Functional bilingual (`ID` / `EN`) internship portfolio built with **Laravel**, **PostgreSQL**, **Blade**, **Tailwind CSS**, and **Alpine.js**.

## Features
- **HR / Technical Reader Mode:** Instant switch between impact-focused summaries and technical architecture notes.
- **Cached Live Project Status (`/api/status`):** Asynchronous health checks for deployed apps and GitHub repo metadata.
- **Live URL Shortener & Traffic Monitor (`/s/{code}`):** Session-scoped interactive demo inspired by the Python + RabbitMQ lab.
- **Tech Radar (`/radar/{slug}`):** Searchable, filterable markdown essays with PostgreSQL-backed reactions.

## Local Development
```sh
cp .env.example .env
composer install
npm install && npm run build
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
