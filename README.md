# Nova Wood — Rebuilt Node.js / Next.js / Express.js Application

The PHP MVC e-commerce codebase has been completely rebuilt as a modern, high-performance, decoupled Javascript/TypeScript full-stack application.

## 📂 Project Architecture

The repository is structured into two main packages:
- **`backend/`**: Express.js server in TypeScript, powered by Prisma ORM and MySQL.
- **`frontend/`**: Next.js 15 App Router in TypeScript with Tailwind CSS, Zod, and Client Translation Context.

---

## 🚀 Quick Start Guide

### 1. Database Configuration
1. Make sure you have a running MySQL server.
2. In the `backend/` directory, copy `.env.example` to `.env` and fill in your connection details:
   ```env
   DATABASE_URL="mysql://username:password@localhost:3306/nova_wood"
   JWT_SECRET="your_jwt_secret_key"
   JWT_EXPIRES_IN="7d"
   ```

### 2. Database Initialization & Seeding
In the `backend/` directory, run:
```bash
# Install backend dependencies
npm install

# Run database migrations to create all 30 tables
npx prisma migrate dev --name init

# Generate the Prisma client
npx prisma generate

# Populate the database with initial categories, setting metrics, sliders, and mock products
npm run db:seed
```

### 3. Running Backend Services
To start the backend development server:
```bash
# Runs dev server with hot-reload (express on port 4000)
npm run dev
```
To build and start for production:
```bash
npm run build
npm start
```

---

## 💻 Frontend Configuration & Launch

1. In the `frontend/` directory, create a `.env.local` file:
   ```env
   NEXT_PUBLIC_API_URL="http://localhost:4000/api"
   ```
2. Launch the frontend Next.js application:
   ```bash
   # Install dependencies
   npm install --legacy-peer-deps

   # Start development server on port 3000
   npm run dev
   ```
3. To test the production build:
   ```bash
   npm run build
   npm start
   ```

---

## 📦 PM2 Production Deployment

To run both services concurrently under a process manager in production, run the following command from the root directory:
```bash
pm2 start ecosystem.config.js
```
This launches the backend API on port `4000` and the frontend server on port `3000`.
