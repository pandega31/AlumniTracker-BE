# Frontend + Backend Integration Quick Guide

This project now uses Laravel API routes (`/api/*`) as the data source for the React frontend.

## 1) Backend setup

Run from `BackEnd`:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

Default backend URL: `http://127.0.0.1:8000`

## 2) Frontend setup

Run from `alumni-connect-main`:

```bash
cp .env.example .env
npm install
npm run dev
```

Vite proxy forwards `/api` requests to `VITE_BACKEND_URL`.

## 3) Seeded accounts

All seeded users use password: `password`

- Alumni examples:
  - `sarah.chen@alumni-connect.test`
  - `michael.torres@alumni-connect.test`
- Existing demo users from `DemoDataSeeder` remain available.

## 4) API endpoints used by frontend pages

Auth:

- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/auth/me` (Bearer token)
- `POST /api/auth/logout` (Bearer token)

Frontend stores the token in local storage and sends `Authorization: Bearer <token>` automatically from `src/lib/api.ts`.

- `GET /api/mentors`
- `GET /api/mentors/{mentor}`
- `GET /api/jobs`
- `POST /api/jobs` (auth required)
- `GET /api/webinars`
- `GET /api/career-paths`
- `GET /api/career-paths/{careerPath}`
- `GET /api/forum-threads`
