# Day 1-3 Learning Path (Step-by-Step)

Use this checklist to understand each setup action before moving on.

## Day 1: Planning and Domain Design
1. Translate assignment into bounded modules:
- Auth
- Asset Requests
- Administration

2. Write status lifecycle and transitions:
- Draft -> Submitted -> Under Review -> Approved/Rejected -> Fulfilled
- Cancelled allowed from Draft/Submitted

3. Define ownership model:
- Employee creates own requests
- Manager reviews team requests
- Admin has global access

4. Finalize table plan and key indexes before writing code.

## Day 2: Backend Project Setup
1. Initialize Laravel project.
2. Create domain models and migrations.
3. Add enums for request status and priority.
4. Build relationships in models.
5. Add seeders for default roles and demo users.
6. Configure API route entrypoint (`/api/v1`).

## Day 3: Frontend Setup + Baseline Verification
1. Initialize Next.js (App Router + Tailwind + TypeScript).
2. Create route skeleton pages:
- `/login`
- `/dashboard`

3. Keep UI simple and placeholder-focused.
4. Run baseline verification:
- Backend migrations and tests
- Frontend lint

## Commands Practiced
```bash
# Laravel
composer create-project laravel/laravel backend
php artisan make:model Role -m
php artisan make:migration create_role_user_table --create=role_user
php artisan migrate:fresh --seed
php artisan test

# Next.js
npx create-next-app@latest frontend --ts --tailwind --eslint --app --src-dir --use-npm --yes
npm run lint
```

## What You Should Understand Before Day 4
- Why modular monolith was chosen
- How each relation supports assignment requirements
- How status enums protect workflow consistency
- How seed data helps manual testing of future auth and authorization
