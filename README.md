# Asset Request & Approval System

This repository contains the Day 1-3 milestone implementation for the assignment.

## Day 1-3 Scope
- Requirement analysis and milestone mapping
- Architecture and ERD definition
- Laravel backend scaffold
- Next.js frontend scaffold
- Initial relational schema and seed data

## Repository Layout
- `backend/`: Laravel 13 API project
- `frontend/`: Next.js 16 (App Router + Tailwind) project
- `docs/day-1-3/`: planning artifacts and learning guide

## Quick Start

### 1) Backend
```bash
cd backend
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Backend health endpoint:
- `GET http://127.0.0.1:8000/api/v1/health`

### 2) Frontend
```bash
cd frontend
npm install
npm run dev
```

Frontend URLs:
- `http://localhost:3000/login`
- `http://localhost:3000/dashboard`

## Seeded Demo Accounts
- `admin@example.com` / `Password123!`
- `manager@example.com` / `Password123!`
- `employee@example.com` / `Password123!`

## Notes
- JWT authentication is intentionally scheduled for Days 4-6.
- Request CRUD and approval workflows start from Day 7 onward.
