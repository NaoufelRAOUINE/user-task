# 📝 Task Manager API & Frontend

A full-stack web application built with **Symfony 6.4 (API Platform)** for the backend and **Vue.js 3** for the frontend.  
It provides user authentication (JWT), role-based access control, and task management with a modern UI.

---

## 🚀 Features

### Backend (Symfony 6.4 + API Platform)
- ✅ User registration, login, logout, password reset  
- ✅ JWT authentication with role-based security (User/Admin)  
- ✅ CRUD operations for tasks (each user manages their own tasks)  
- ✅ API documented with Swagger & API Platform  
- ✅ PostgreSQL support  
- ✅ Fixtures with Faker for sample data  

### Frontend (Vue.js 3 + Vite)
- 🎨 Modern and responsive UI  
- 🔐 Authentication with JWT  
- 📂 Task management (list, create, edit, delete)  
- 🌐 API consumption via Axios  

---

## 🛠️ Installation

### 1. Clone the repository
bash
git clone https://github.com/your-username/your-project.git
cd your-project
2. Backend setup (Symfony)
bash
Copier le code
cd backend
composer install
cp .env .env.local
# configure DATABASE_URL and JWT_PASSPHRASE

# Generate JWT keys
php bin/console lexik:jwt:generate-keypair

# Run migrations
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate

# Load fixtures
php bin/console doctrine:fixtures:load
Run the API server:

bash
Copier le code
symfony serve
API will be available at: 👉 http://localhost:8000/api
Docs at: 👉 http://localhost:8000/api/docs

3. Frontend setup (Vue.js)
bash
Copier le code
cd frontend
npm install
npm run dev
Frontend will be available at: 👉 http://localhost:5173

📂 Project structure
bash
Copier le code
.
├── backend/        # Symfony 6.4 + API Platform
│   ├── src/Entity/ # User, Task entities
│   ├── src/Security/ # Voters & JWT config
│   └── ...
└── frontend/       # Vue.js 3 + Vite
    ├── src/
    └── ...
✅ Roadmap
 User & Task entities

 Authentication (JWT)

 Role-based access control

 Vue frontend with authentication & task CRUD

 Password reset via email

 Dockerization for dev/prod


