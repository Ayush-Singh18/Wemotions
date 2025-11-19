# Wemotions – Anonymous Chat using Tor + Random Message Injection

This project is a privacy-focused anonymous chat system integrating:

- Tor network routing  
- Random (stochastic) message injection  
- End-to-end encrypted communication  
- Real-time moderation  
- Secure JWT authentication  
- REST APIs using Symfony (PHP)  
- MongoDB / SQL support  
- Dockerized environment

---

## Features

### 🔐 Privacy & Security
- Tor proxy routing
- Random fake message injection (anti-traffic analysis)
- JWT-based authentication
- Sanitized input to avoid XSS/Injection

### 💬 Chat System
- Anonymous chatroom
- Random message delays
- User ID masking
- Real-time updates

### 🧱 Tech Stack
- **Backend:** Symfony (PHP 8.1)
- **Database:** PostgreSQL / MySQL
- **Frontend:** HTML, CSS, JS
- **Containerization:** Docker + Docker Compose
- **Security:** JWT, CSRF protection

---

## Setup Instructions

### 1️⃣ Clone Repo
```bash
git clone https://github.com/<your-username>/Wemotions.git
cd Wemotions
