# Setup LMS Literasi Keuangan Berkelanjutan

## Quick Start Guide

### 1. Buat Database  
Buka phpMyAdmin (http://localhost/phpmyadmin) dan jalankan:
```sql
CREATE DATABASE lms_literasi_keuangan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Run Migrations & Seed Data
```bash
cd c:\xampp\htdocs\lms\lms
php artisan migrate:fresh --seed
```

### 3. Build Assets
```bash
npm install
npm run build
```

### 4. Start Server
```bash
php artisan serve
```

Buka: **http://localhost:8000**

## Test Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@lms.com | password |
| Dosen | dosen@lms.com | password |
| Mahasiswa | mahasiswa@lms.com | password |

## Features Implemented

✅ Modern green-themed landing page  
✅ Role-based dashboards (Admin, Dosen, Mahasiswa)  
✅ 6 Financial Literacy Chapters with Indonesian content  
✅ Chapter viewing with materials (Theory, Video, Case Study, Reflection)  
✅ **Working Budget Simulator** with sustainability scoring  
✅ Progress tracking system  
✅ Authentication with Laravel Breeze  

## Database Schema

- Users (with roles: admin, dosen, mahasiswa)
- Chapters (6 bab literasi keuangan)
- Materials (per chapter, various types)
- Quizzes & Questions
- Kelas (Classes) & Students
- Progress tracking
- Certificates
- Articles

## Next Steps

See `walkthrough.md` for:
- Complete feature list
- Detailed testing guide
- Implementation roadmap
- Known limitations

**Selamat menggunakan LMS Literasi Keuangan Berkelanjutan! 🌱**
