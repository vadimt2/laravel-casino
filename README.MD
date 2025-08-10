# 🎰 Slot Machine Game

A Laravel + React (Inertia.js) slot machine game with server-side session state, staggered reel spin animations, and cash-out logic.

## 🚀 Installation

### 1. Install PHP dependencies

```bash
composer install
```

### 2. Install Node dependencies

```bash
npm install
```

## 🛠 Development

### Start Laravel server and Start Vite for frontend assets

```bash
composer run dev
```

## 🌐 Access the App

Once both the Laravel server and Vite are running, open your browser at:

[http://localhost:8000/](http://localhost:8000/)

---

## 🧪 Testing

Run tests:

```bash
php artisan test --filter=SlotMachineServiceTest
```

---

## 📌 Notes

- Game state is stored in the server session.
- Use **Roll** to spin the reels.
- **Cash Out** moves credits to the bank.
- **Start Over** clears the game session.

Enjoy spinning! 🎰